<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\FulfilmentOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use App\Services\Order\OrderStateMachine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SellerFlipkartOrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $sellerUser;
    protected Seller $seller;
    protected Store $store;
    protected Customer $customer;
    protected ProductVariant $variant;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);

        $this->sellerUser = User::factory()->create();
        $this->sellerUser->assignRole('seller');

        $this->seller = Seller::factory()->create([
            'user_id' => $this->sellerUser->id,
            'status' => 'approved',
        ]);

        $this->store = Store::factory()->create([
            'seller_id' => $this->seller->id,
            'name' => 'Ludhiana Hub',
        ]);

        $customerUser = User::factory()->create();
        $customerUser->assignRole('customer');
        $this->customer = Customer::create(['user_id' => $customerUser->id]);

        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'seller_id' => $this->seller->id,
            'category_id' => $category->id,
        ]);
        $this->variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'sku' => 'FK-SKU-001',
            'selling_price' => 575.00,
        ]);
    }

    protected function createPackage(string $foStatus = 'placed', OrderStatus $orderStatus = OrderStatus::PLACED): FulfilmentOrder
    {
        $order = Order::factory()->create([
            'customer_id' => $this->customer->id,
            'status' => $orderStatus,
            'total' => 575.00,
        ]);

        $fo = FulfilmentOrder::factory()->create([
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'store_id' => $this->store->id,
            'fulfilment_type' => FulfilmentType::STANDARD,
            'status' => $foStatus,
            'subtotal' => 575.00,
            'seller_payable' => 517.50,
        ]);

        OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $this->variant->product_id,
            'variant_id' => $this->variant->id,
            'title' => 'Remote Control Stunt Car 360',
            'sku' => 'FK-SKU-001',
            'qty' => 1,
            'price' => 575.00,
            'total' => 575.00,
            'tax_amount' => 0,
        ]);

        return $fo;
    }

    public function test_flipkart_forward_orders_console_renders_all_seven_stages(): void
    {
        $this->createPackage('placed', OrderStatus::PLACED);
        $this->createPackage('upcoming', OrderStatus::PENDING);

        $response = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'to_accept']));

        $response->assertOk()
            ->assertSee('Forward Orders')
            ->assertSee('To Accept')
            ->assertSee('To Pack')
            ->assertSee('To Dispatch')
            ->assertSee('In Transit')
            ->assertSee('Pending Service')
            ->assertSee('Completed Orders')
            ->assertSee('Upcoming Orders')
            ->assertSee('Accept Order');
    }

    public function test_complete_flipkart_order_lifecycle_from_upcoming_to_rider_pickup_and_delivery(): void
    {
        Bus::fake();

        // 1. Upcoming Order (pending payment / pre-dispatch)
        $upcomingFo = $this->createPackage('upcoming', OrderStatus::PENDING);

        $upcomingPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'upcoming']));
        $upcomingPage->assertOk()
            ->assertSee($upcomingFo->fulfilment_order_number)
            ->assertSee('Upcoming');

        // 2. Order becomes Placed -> appears in To Accept
        $fo = $this->createPackage('placed', OrderStatus::PLACED);

        $toAcceptPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'to_accept']));
        $toAcceptPage->assertOk()->assertSee($fo->fulfilment_order_number);

        // 3. Seller clicks Accept Order -> moves to To Pack (Pending Label)
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.accept', $fo))
            ->assertRedirect();

        $this->assertEquals('confirmed', $fo->fresh()->status);
        $this->assertNotNull($fo->fresh()->accepted_at);

        $pendingLabelPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'to_pack', 'sub_tab' => 'pending_label']));
        $pendingLabelPage->assertOk()->assertSee($fo->fulfilment_order_number)->assertSee('Print Labels');

        // 4. Seller clicks Print Labels -> moves to To Pack (Pending RTD)
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.pack_label', $fo))
            ->assertRedirect()
            ->assertSessionHas('open_label_url');

        $this->assertEquals('packed', $fo->fresh()->status);
        $this->assertNotNull($fo->fresh()->packed_at);

        $pendingRtdPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'to_pack', 'sub_tab' => 'pending_rtd']));
        $pendingRtdPage->assertOk()->assertSee($fo->fulfilment_order_number)->assertSee('Mark RTD');

        // 5. Seller clicks Mark RTD -> moves to To Dispatch (Awaiting Rider Pickup)
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.mark_rtd', $fo))
            ->assertRedirect();

        $this->assertEquals('ready_to_ship', $fo->fresh()->status);
        $this->assertNotNull($fo->fresh()->ready_at);

        $toDispatchPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'to_dispatch']));
        $toDispatchPage->assertOk()
            ->assertSee($fo->fulfilment_order_number)
            ->assertSee('Awaiting Rider Pickup');

        // 6. Rider picks up order -> In Transit -> Out for Delivery -> Delivered
        /** @var OrderStateMachine $stateMachine */
        $stateMachine = app(OrderStateMachine::class);
        $stateMachine->transitionFulfilmentOrder($fo->fresh(), 'picked_up', 'Picked up by rider');
        $stateMachine->transitionFulfilmentOrder($fo->fresh(), 'in_transit', 'In transit to hub');

        $inTransitPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'in_transit']));
        $inTransitPage->assertOk()->assertSee($fo->fulfilment_order_number);

        $stateMachine->transitionFulfilmentOrder($fo->fresh(), 'out_for_delivery', 'Out for delivery');
        $stateMachine->transitionFulfilmentOrder($fo->fresh(), 'delivered', 'Delivered by rider');

        $completedPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'completed']));
        $completedPage->assertOk()
            ->assertSee($fo->fulfilment_order_number)
            ->assertSee('Delivered');
    }

    public function test_bulk_accept_pack_and_mark_rtd_and_smart_groups_view(): void
    {
        Bus::fake();

        $fo1 = $this->createPackage('placed', OrderStatus::PLACED);
        $fo2 = $this->createPackage('placed', OrderStatus::PLACED);

        // Smart Groups view renders grouped orders
        $smartView = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'to_accept', 'view' => 'smart_groups']));
        $smartView->assertOk()->assertSee('2 Orders');

        // Bulk Accept
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.bulk_action'), [
                'action' => 'accept',
                'order_ids' => [$fo1->id, $fo2->id],
            ])
            ->assertRedirect();

        $this->assertEquals('confirmed', $fo1->fresh()->status);
        $this->assertEquals('confirmed', $fo2->fresh()->status);

        // Bulk Print Labels / Pack
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.bulk_action'), [
                'action' => 'pack_label',
                'order_ids' => [$fo1->id, $fo2->id],
            ])
            ->assertRedirect();

        $this->assertEquals('packed', $fo1->fresh()->status);
        $this->assertEquals('packed', $fo2->fresh()->status);

        // Bulk Mark RTD
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.bulk_action'), [
                'action' => 'mark_rtd',
                'order_ids' => [$fo1->id, $fo2->id],
            ])
            ->assertRedirect();

        $this->assertEquals('ready_to_ship', $fo1->fresh()->status);
        $this->assertEquals('ready_to_ship', $fo2->fresh()->status);
    }

    public function test_seller_can_download_orders_csv_export(): void
    {
        $this->createPackage('placed', OrderStatus::PLACED);

        $response = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.export', ['stage' => 'to_accept']));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));
    }

    public function test_upcoming_orders_can_be_released_manually_and_automatically(): void
    {
        // 1. Future dispatch_after order stays in Upcoming Orders
        $futureFo = $this->createPackage('upcoming', OrderStatus::PLACED);
        $futureFo->update(['dispatch_after' => now()->addHours(4)]);

        // 2. Past dispatch_after order auto-releases to To Accept when seller opens orders
        $dueFo = $this->createPackage('upcoming', OrderStatus::PLACED);
        $dueFo->update(['dispatch_after' => now()->subMinutes(5)]);

        $upcomingPage = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'upcoming']));

        $upcomingPage->assertOk()
            ->assertSee($futureFo->fulfilment_order_number)
            ->assertSee('Move to Accept')
            ->assertSee('Cancel Order');

        $this->assertEquals('placed', $dueFo->fresh()->status);
        $this->assertEquals('upcoming', $futureFo->fresh()->status);

        // 3. Seller manually moves future order to To Accept
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.release_upcoming', $futureFo))
            ->assertRedirect();

        $this->assertEquals('placed', $futureFo->fresh()->status);
    }

    public function test_shipping_label_pdf_and_bulk_labels_sheet_work(): void
    {
        $fo = $this->createPackage('packed', OrderStatus::PROCESSING);

        $pdfResponse = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.shipping_label', $fo));

        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $bulkResponse = $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.bulk_labels', ['ids' => $fo->id]));

        $bulkResponse->assertOk()
            ->assertSee($fo->fulfilment_order_number)
            ->assertSee('Print All Labels');
    }
}

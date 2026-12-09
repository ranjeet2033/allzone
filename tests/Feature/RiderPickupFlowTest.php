<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ShipmentStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\FulfilmentOrder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Shipment;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RiderPickupFlowTest extends TestCase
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
            'name' => 'Allzone Dispatch Hub',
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
            'sku' => 'RIDER-SKU-01',
            'selling_price' => 999.00,
        ]);
    }

    protected function createReadyToDispatchPackage(string $awb, PaymentMethod $paymentMethod = PaymentMethod::COD): array
    {
        Bus::fake();

        $order = Order::factory()->create([
            'customer_id' => $this->customer->id,
            'status' => OrderStatus::PROCESSING,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentMethod === PaymentMethod::COD ? PaymentStatus::COD_PENDING : PaymentStatus::PAID,
            'total' => 999.00,
        ]);

        $fo = FulfilmentOrder::factory()->create([
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'store_id' => $this->store->id,
            'fulfilment_type' => FulfilmentType::STANDARD,
            'status' => 'packed',
            'subtotal' => 999.00,
            'seller_payable' => 900.00,
        ]);

        OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $this->variant->product_id,
            'variant_id' => $this->variant->id,
            'title' => 'Allzone Smart Kettle',
            'sku' => 'RIDER-SKU-01',
            'qty' => 1,
            'price' => 999.00,
            'total' => 999.00,
            'tax_amount' => 0,
        ]);

        // Seller clicks Mark RTD -> moves to To Dispatch (ready_to_ship)
        $this->actingAs($this->sellerUser)
            ->post(route('seller.orders.mark_rtd', $fo))
            ->assertRedirect();

        $this->assertEquals('ready_to_ship', $fo->fresh()->status);

        $shipment = Shipment::create([
            'fulfilment_order_id' => $fo->id,
            'shipment_number' => 'SHP-' . $awb,
            'awb' => $awb,
            'provider' => 'allzone_cargo',
            'courier' => 'ALLZONE Cargo',
            'status' => ShipmentStatus::MANIFEST_CREATED,
            'pickup_status' => 'scheduled',
            'cod_amount' => $paymentMethod === PaymentMethod::COD ? 999.00 : 0,
        ]);

        return [$order, $fo, $shipment];
    }

    public function test_cargo_webhook_rider_pickup_updates_seller_and_customer_order_end_to_end(): void
    {
        config(['services.cargo.fake' => true]);

        [$order, $fo, $shipment] = $this->createReadyToDispatchPackage('AZL-RIDER-1001', PaymentMethod::COD);

        // Verify order is in To Dispatch before rider arrives
        $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'to_dispatch']))
            ->assertOk()
            ->assertSee($fo->fulfilment_order_number)
            ->assertSee('Awaiting Rider Pickup');

        // 1. Rider picks up package
        $this->postJson('/api/v1/cargo/webhook', [
            'event' => 'shipment.picked_up',
            'data' => [
                'awb' => 'AZL-RIDER-1001',
                'location' => 'Ludhiana Origin Hub',
                'activity' => 'Picked up by Rider #R-21',
            ],
        ])->assertOk();

        $this->assertEquals('picked_up', $fo->fresh()->status);
        $this->assertEquals(ShipmentStatus::PICKED_UP, $shipment->fresh()->status);
        $this->assertEquals('completed', $shipment->fresh()->pickup_status);

        // Seller panel now shows it in In Transit
        $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'in_transit']))
            ->assertOk()
            ->assertSee($fo->fulfilment_order_number);

        // 2. In Transit
        $this->postJson('/api/v1/cargo/webhook', [
            'event' => 'shipment.in_transit',
            'data' => ['awb' => 'AZL-RIDER-1001', 'location' => 'Delhi Mother Hub'],
        ])->assertOk();
        $this->assertEquals('in_transit', $fo->fresh()->status);

        // 3. Out for Delivery
        $this->postJson('/api/v1/cargo/webhook', [
            'event' => 'shipment.out_for_delivery',
            'data' => ['awb' => 'AZL-RIDER-1001', 'location' => 'Local Delivery Hub'],
        ])->assertOk();
        $this->assertEquals('out_for_delivery', $fo->fresh()->status);
        $this->assertEquals(OrderStatus::OUT_FOR_DELIVERY, $order->fresh()->status);

        // 4. Delivered by Rider
        $this->postJson('/api/v1/cargo/webhook', [
            'event' => 'shipment.delivered',
            'data' => ['awb' => 'AZL-RIDER-1001', 'location' => 'Customer Doorstep'],
        ])->assertOk();

        $this->assertEquals('delivered', $fo->fresh()->status);
        $this->assertEquals(OrderStatus::DELIVERED, $order->fresh()->status);
        $this->assertDatabaseHas('cod_remittances', [
            'shipment_id' => $shipment->id,
            'seller_id' => $this->seller->id,
        ]);

        // Seller panel now shows it in Completed Orders
        $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'completed']))
            ->assertOk()
            ->assertSee($fo->fulfilment_order_number)
            ->assertSee('Delivered');
    }

    public function test_shiprocket_webhook_rider_pickup_and_delivery_updates_order(): void
    {
        [$order, $fo, $shipment] = $this->createReadyToDispatchPackage('SR-RIDER-2002', PaymentMethod::COD);

        // 1. Shiprocket Rider Picks Up (status_id: 19)
        $this->postJson('/api/v1/shiprocket/webhook', [
            'awb' => 'SR-RIDER-2002',
            'current_status_id' => 19,
            'current_status' => 'PICKED UP',
            'current_city' => 'Ludhiana',
        ])->assertOk();

        $this->assertEquals('picked_up', $fo->fresh()->status);
        $this->assertEquals(ShipmentStatus::PICKED_UP, $shipment->fresh()->status);

        // 2. Shiprocket Delivered (status_id: 7)
        $this->postJson('/api/v1/shiprocket/webhook', [
            'awb' => 'SR-RIDER-2002',
            'current_status_id' => 7,
            'current_status' => 'DELIVERED',
            'current_city' => 'Chandigarh',
        ])->assertOk();

        $this->assertEquals('delivered', $fo->fresh()->status);
        $this->assertEquals(OrderStatus::DELIVERED, $order->fresh()->status);
        $this->assertDatabaseHas('cod_remittances', [
            'shipment_id' => $shipment->id,
            'seller_id' => $this->seller->id,
        ]);
    }

    public function test_pending_service_ndr_and_completed_orders_render_with_product_images(): void
    {
        config(['services.cargo.fake' => true]);

        // 1. Pending Service via Cargo NDR webhook
        [$order1, $fo1, $shipment1] = $this->createReadyToDispatchPackage('AZL-NDR-3001', PaymentMethod::UPI);

        $this->postJson('/api/v1/cargo/webhook', [
            'event' => 'shipment.picked_up',
            'data' => ['awb' => 'AZL-NDR-3001'],
        ])->assertOk();

        $this->postJson('/api/v1/cargo/webhook', [
            'event' => 'shipment.ndr',
            'data' => [
                'awb' => 'AZL-NDR-3001',
                'reason' => 'Customer phone unreachable',
                'attempt_number' => 1,
            ],
        ])->assertOk();

        $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'pending_service']))
            ->assertOk()
            ->assertSee($fo1->fulfilment_order_number)
            ->assertSee('Customer phone unreachable');

        // 2. Completed Orders renders product image even if variant_id is null (falls back to product.primary_image_url)
        [$order2, $fo2, $shipment2] = $this->createReadyToDispatchPackage('AZL-COMP-4001', PaymentMethod::UPI);
        \App\Models\ProductMedia::create([
            'product_id' => $this->variant->product_id,
            'path' => 'products/test-kettle.jpg',
            'type' => 'image',
            'sort_order' => 0,
        ]);

        $this->postJson('/api/v1/cargo/webhook', [
            'event' => 'shipment.delivered',
            'data' => ['awb' => 'AZL-COMP-4001'],
        ])->assertOk();

        $this->actingAs($this->sellerUser)
            ->get(route('seller.orders.index', ['stage' => 'completed']))
            ->assertOk()
            ->assertSee($fo2->fulfilment_order_number)
            ->assertSee('products/test-kettle.jpg')
            ->assertSee('Delivered');
    }
}

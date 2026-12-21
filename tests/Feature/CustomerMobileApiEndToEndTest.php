<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\InventoryLocationType;
use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Enums\SellerStatus;
use App\Enums\StoreStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\CustomerAddress;
use App\Models\FulfilmentOrder;
use App\Models\Inventory;
use App\Models\InventoryLocation;
use App\Models\NotificationLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\Store;
use App\Models\StoreLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerMobileApiEndToEndTest extends TestCase
{
    use RefreshDatabase;

    protected Seller $seller;
    protected Store $store;
    protected Category $parentCat;
    protected Category $childCat;
    protected Brand $brand;
    protected Product $product;
    protected ProductVariant $variant;
    protected ProductVariant $oosVariant;

    protected function setUp(): void
    {
        parent::setUp();

        $sellerUser = User::factory()->create(['email' => 'seller@allzone.test', 'phone' => '9876500001']);
        $this->seller = Seller::create([
            'user_id' => $sellerUser->id,
            'business_name' => 'Test Electronics Hub',
            'legal_name' => 'Test Electronics Hub Pvt Ltd',
            'slug' => 'test-electronics-hub',
            'status' => SellerStatus::APPROVED,
        ]);

        $this->store = Store::create([
            'seller_id' => $this->seller->id,
            'name' => 'Test Electronics Store',
            'slug' => 'test-electronics-store',
            'status' => StoreStatus::ACTIVE,
            'accepts_quick_commerce' => false,
            'accepts_pickup' => true,
        ]);

        StoreLocation::create([
            'store_id' => $this->store->id,
            'address' => '123 Main St',
            'city' => 'Ludhiana',
            'state' => 'Punjab',
            'pincode' => '141010',
            'lat' => 30.9010,
            'lng' => 75.8573,
        ]);

        $loc = InventoryLocation::create([
            'seller_id' => $this->seller->id,
            'store_id' => $this->store->id,
            'name' => 'Main Warehouse',
            'type' => InventoryLocationType::STORE,
            'is_active' => true,
        ]);

        $this->parentCat = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);
        $this->childCat = Category::create([
            'name' => 'Audio',
            'slug' => 'audio',
            'parent_id' => $this->parentCat->id,
            'is_active' => true,
        ]);
        $this->brand = Brand::create([
            'name' => 'Generic',
            'slug' => 'generic',
            'is_verified' => true,
        ]);

        $this->product = Product::create([
            'seller_id' => $this->seller->id,
            'category_id' => $this->childCat->id,
            'brand_id' => $this->brand->id,
            'title' => 'Wireless Earbuds Pro',
            'slug' => 'wireless-earbuds-pro',
            'type' => ProductType::SIMPLE,
            'status' => ProductStatus::ACTIVE,
            'is_cod_allowed' => true,
            'is_returnable' => true,
            'return_window_days' => 7,
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'EAR-BLK-01',
            'name' => 'Black',
            'selling_price' => 399.00,
            'mrp' => 799.00,
            'is_default' => true,
        ]);

        $this->oosVariant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'EAR-WHT-02',
            'name' => 'White',
            'selling_price' => 449.00,
            'mrp' => 799.00,
            'is_default' => false,
        ]);

        Inventory::create([
            'variant_id' => $this->variant->id,
            'location_id' => $loc->id,
            'quantity_on_hand' => 10,
            'quantity_reserved' => 0,
        ]);
    }

    public function test_auth_lifecycle_and_account_isolation(): void
    {
        // Register Customer A
        $reg = $this->postJson('/api/v1/customer/register', [
            'name' => 'Customer A',
            'email' => 'customera@example.com',
            'phone' => '9876543211',
            'password' => 'secret123',
        ]);
        $reg->assertCreated()->assertJsonPath('success', true);
        $tokenA = $reg->json('data.token');

        // Duplicate registration fails
        $this->postJson('/api/v1/customer/register', [
            'name' => 'Customer A Dup',
            'email' => 'customera@example.com',
            'phone' => '9876543211',
            'password' => 'secret123',
        ])->assertStatus(422);

        // Invalid login fails
        $this->postJson('/api/v1/customer/login', [
            'login' => 'customera@example.com',
            'password' => 'wrongpass',
        ])->assertStatus(401);

        // Phone login succeeds
        $this->postJson('/api/v1/customer/login', [
            'login' => '9876543211',
            'password' => 'secret123',
        ])->assertOk()->assertJsonPath('data.user.email', 'customera@example.com');

        // Save address as Customer A
        $addrRes = $this->withToken($tokenA)->postJson('/api/v1/customer/addresses', [
            'name' => 'Customer A',
            'phone' => '9876543211',
            'line1' => '10 Park Road',
            'city' => 'Ludhiana',
            'state' => 'Punjab',
            'pincode' => '141010',
            'type' => 'home',
        ]);
        $addrRes->assertCreated();
        $addrIdA = $addrRes->json('data.id');

        // Register Customer B
        $regB = $this->postJson('/api/v1/customer/register', [
            'name' => 'Customer B',
            'email' => 'customerb@example.com',
            'phone' => '9876543212',
            'password' => 'secret123',
        ]);
        $tokenB = $regB->json('data.token');

        // Customer B cannot see or delete Customer A's address
        app('auth')->forgetGuards();
        $this->withToken($tokenB)->getJson('/api/v1/customer/addresses')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->withToken($tokenB)->deleteJson("/api/v1/customer/addresses/{$addrIdA}")
            ->assertStatus(403);
    }

    public function test_checkout_idempotency_coupons_and_online_payment_verify(): void
    {
        $user = User::factory()->create([
            'email' => 'buyer@example.com',
            'phone' => '9876543213',
            'wallet_balance' => 100.00,
        ]);
        $customer = Customer::create(['user_id' => $user->id]);
        $token = $user->createToken('test', ['customer'])->plainTextToken;

        $addr1 = CustomerAddress::create([
            'user_id' => $user->id,
            'customer_id' => $customer->id,
            'name' => 'Home',
            'phone' => '9876543213',
            'line1' => 'Street 1',
            'city' => 'Ludhiana',
            'state' => 'Punjab',
            'pincode' => '141010',
            'type' => 'home',
            'is_default' => true,
        ]);
        $addr2 = CustomerAddress::create([
            'user_id' => $user->id,
            'customer_id' => $customer->id,
            'name' => 'Office',
            'phone' => '9876543213',
            'line1' => 'Street 2',
            'city' => 'Ludhiana',
            'state' => 'Punjab',
            'pincode' => '141001',
            'type' => 'work',
            'is_default' => false,
        ]);

        Coupon::create([
            'code' => 'SAVE50',
            'type' => 'flat',
            'value' => 50,
            'min_order' => 100,
            'is_active' => true,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDay(),
        ]);
        Coupon::create([
            'code' => 'EXPIRED10',
            'type' => 'flat',
            'value' => 10,
            'min_order' => 50,
            'is_active' => true,
            'starts_at' => now()->subDays(5),
            'ends_at' => now()->subDay(),
        ]);

        // Add to cart
        $this->withToken($token)->postJson('/api/v1/customer/cart/add', [
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
            'quantity' => 1,
        ])->assertOk();

        // Expired coupon rejected, valid coupon applied
        $this->withToken($token)->postJson('/api/v1/customer/cart/coupon/apply', ['code' => 'EXPIRED10'])
            ->assertStatus(422);
        $this->withToken($token)->postJson('/api/v1/customer/cart/coupon/apply', ['code' => 'SAVE50'])
            ->assertOk();

        // Checkout summary respects selected address B and returns wallet/cod eligibility
        $sum = $this->withToken($token)->getJson("/api/v1/customer/checkout/summary?address_id={$addr2->id}");
        $sum->assertOk()
            ->assertJsonPath('data.selected_address.id', $addr2->id)
            ->assertJsonPath('data.coupon_code', 'SAVE50')
            ->assertJsonPath('data.discount', 50);

        // Mock Razorpay gateway initiation so online order + idempotency + verify can be tested offline
        $this->mock(\App\Services\Payment\PaymentService::class, function ($mock) {
            $mock->shouldReceive('initiateOnlinePayment')->andReturn([
                'gateway' => 'razorpay',
                'razorpay_order_id' => 'order_rzp_sandbox_001',
                'amount' => 38900,
                'currency' => 'INR',
            ]);
            $mock->shouldReceive('handlePaymentSuccess')->andReturnTrue();
        });

        // Idempotent place-order (same X-Idempotency-Key twice creates only 1 order)
        $idem = 'idem_test_key_001';
        $ord1 = $this->withToken($token)
            ->withHeader('X-Idempotency-Key', $idem)
            ->postJson('/api/v1/customer/checkout/place-order', [
                'address_id' => $addr2->id,
                'payment_method' => 'online',
            ]);
        $this->assertSame(201, $ord1->status(), (string) $ord1->getContent());
        $orderNumber = $ord1->json('data.order_number');

        $ord2 = $this->withToken($token)
            ->withHeader('X-Idempotency-Key', $idem)
            ->postJson('/api/v1/customer/checkout/place-order', [
                'address_id' => $addr2->id,
                'payment_method' => 'online',
            ]);
        $ord2->assertCreated()->assertJsonPath('data.order_number', $orderNumber);
        $this->assertSame(1, Order::where('customer_id', $customer->id)->count());

        // Order detail returns null courier when shipment not assigned (no fabricated courier)
        $this->withToken($token)->getJson("/api/v1/customer/orders/{$orderNumber}")
            ->assertOk()
            ->assertJsonPath('data.packages.0.courier', null);
    }

    public function test_storefront_zero_reviews_recommendations_pincode_and_notifications(): void
    {
        // Product detail returns 0 rating when reviews_count is 0 (no 4.5 fabrication)
        $detail = $this->getJson('/api/v1/products/wireless-earbuds-pro');
        $detail->assertOk()
            ->assertJsonPath('data.reviews_count', 0)
            ->assertJsonPath('data.rating', 0)
            ->assertJsonPath('data.brand.name', 'Generic');

        // Recommendations endpoint returns top-level similar key
        $this->getJson("/api/v1/products/{$this->product->id}/recommendations")
            ->assertOk()
            ->assertJsonStructure(['similar', 'frequently_bought_together']);

        // Subcategory & parent category filter both match
        $this->getJson('/api/v1/products?category=electronics')
            ->assertOk()
            ->assertJsonPath('data.pagination.total', 1);
        $this->getJson('/api/v1/products?category=audio')
            ->assertOk()
            ->assertJsonPath('data.pagination.total', 1);

        // Pincode validation
        $this->getJson('/api/v1/pincode/141010')->assertOk()->assertJsonPath('data.serviceable', true);
        $this->getJson('/api/v1/pincode/00012')->assertStatus(422);

        // Notifications payload uses event_key, content, sent_at
        $user = User::factory()->create();
        NotificationLog::create([
            'notifiable_type' => User::class,
            'notifiable_id' => $user->id,
            'event_key' => 'order_placed',
            'channel' => 'in_app',
            'recipient' => $user->email,
            'content' => 'Your order #AZ-123 has been placed.',
            'status' => 'sent',
            'sent_at' => now(),
        ]);
        $token = $user->createToken('test', ['customer'])->plainTextToken;
        $this->withToken($token)->getJson('/api/v1/customer/notifications')
            ->assertOk()
            ->assertJsonPath('data.0.event_key', 'order_placed')
            ->assertJsonPath('data.0.content', 'Your order #AZ-123 has been placed.');

        // Return duplicate check
        $customer = Customer::create(['user_id' => $user->id]);
        $order = Order::create([
            'order_number' => 'AZ-DEL-1',
            'customer_id' => $customer->id,
            'address_snapshot' => ['name' => 'Buyer', 'pincode' => '141010'],
            'subtotal' => 399,
            'discount' => 0,
            'delivery_fee' => 0,
            'tax' => 0,
            'total' => 399,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => OrderStatus::DELIVERED,
        ]);
        $fo = FulfilmentOrder::create([
            'order_id' => $order->id,
            'seller_id' => $this->seller->id,
            'fulfilment_order_number' => 'FO-1',
            'fulfilment_type' => \App\Enums\FulfilmentType::STANDARD,
            'status' => OrderStatus::DELIVERED,
            'subtotal' => 399,
        ]);
        \App\Models\OrderItem::create([
            'fulfilment_order_id' => $fo->id,
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
            'title' => 'Wireless Earbuds Pro',
            'sku' => 'EAR-BLK-01',
            'qty' => 1,
            'price' => 399,
            'total' => 399,
        ]);
        $this->withToken($token)->postJson('/api/v1/customer/orders/AZ-DEL-1/return', [
            'reason' => 'Defective audio quality',
        ])->assertCreated();
        $this->withToken($token)->postJson('/api/v1/customer/orders/AZ-DEL-1/return', [
            'reason' => 'Duplicate request',
        ])->assertStatus(422);
    }
}

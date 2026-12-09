<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserStatus;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GuestCartMergeAndCustomerPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cart_item_persists_after_login_and_shows_in_customer_panel(): void
    {
        Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);

        $sellerUser = User::factory()->create();
        $seller = Seller::factory()->create(['user_id' => $sellerUser->id, 'status' => 'approved']);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Allzone Smart Air Fryer',
            'status' => 'active',
        ]);
        $variant = ProductVariant::factory()->create([
            'product_id' => $product->id,
            'selling_price' => 3499.00,
        ]);

        $customerUser = User::factory()->create([
            'email' => 'buyer@allzone.in',
            'password' => Hash::make('Secret@123'),
            'status' => UserStatus::ACTIVE,
        ]);
        $customerUser->assignRole('customer');
        Customer::create(['user_id' => $customerUser->id]);

        // 1. Guest adds product to cart
        $this->post(route('cart.add'), [
            'variant_id' => $variant->id,
            'quantity' => 2,
        ])->assertRedirect();

        // 2. Guest logs in
        $this->post(route('login.submit'), [
            'email' => 'buyer@allzone.in',
            'password' => 'Secret@123',
        ])->assertRedirect();

        // 3. Cart page shows the merged item
        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Allzone Smart Air Fryer');

        // 4. Customer Panel (/customer/profile) shows My Cart count and item
        $this->get(route('customer.profile'))
            ->assertOk()
            ->assertSee('My Cart')
            ->assertSee('Items in Your Cart (2)')
            ->assertSee('Allzone Smart Air Fryer');
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\SellerStatus;
use App\Enums\SellerType;
use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSellerEditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_admin_can_update_seller_and_owner_details(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');

        $sellerUser = User::factory()->create([
            'name' => 'Old Owner',
            'email' => 'old@example.com',
            'phone' => '9000000001',
        ]);
        $sellerUser->assignRole('seller_owner');

        $seller = Seller::create([
            'user_id' => $sellerUser->id,
            'business_name' => 'Old Store Name',
            'legal_name' => 'Old Legal Name',
            'seller_type' => SellerType::MARKETPLACE,
            'category_focus' => 'Electronics',
            'pan' => 'ABCDE1234F',
            'gstin' => '29ABCDE1234F1Z5',
            'status' => SellerStatus::APPROVED,
        ]);

        $store = Store::create([
            'seller_id' => $seller->id,
            'name' => 'Old Storefront',
            'slug' => 'old-storefront',
        ]);

        $response = $this->actingAs($admin)->put(route('admin.sellers.update', $seller), [
            'business_name' => 'Updated ALLZONE Store',
            'legal_name' => 'Updated Legal Entity LLP',
            'seller_type' => SellerType::BRAND->value,
            'category_focus' => 'Home Appliances',
            'owner_name' => 'New Owner Name',
            'email' => 'new@example.com',
            'phone' => '9888888888',
            'pan' => 'pqrst5678k',
            'gstin' => '03pqrst5678k1z2',
            'bank_name' => 'HDFC Bank',
            'account_holder' => 'Updated Legal Entity LLP',
            'account_no' => '50100223344556',
            'ifsc' => 'hdfc0001234',
            'branch_name' => 'Pratapgarh Main',
            'store_name' => 'New ALLZONE Flagship',
            'address' => '12 Civil Lines',
            'city' => 'Pratapgarh',
            'state' => 'Uttar Pradesh',
            'pincode' => '230001',
        ]);

        $response->assertRedirect(route('admin.sellers.show', ['seller' => $seller, 'tab' => 'kyc']));
        $response->assertSessionHas('success');

        $seller->refresh();
        $sellerUser->refresh();
        $store->refresh();
        $bank = $seller->bankAccounts()->first();
        $loc = $store->locations()->first();

        $this->assertEquals('Updated ALLZONE Store', $seller->business_name);
        $this->assertEquals('Updated Legal Entity LLP', $seller->legal_name);
        $this->assertEquals(SellerType::BRAND, $seller->seller_type);
        $this->assertEquals('Home Appliances', $seller->category_focus);
        $this->assertEquals('PQRST5678K', $seller->pan);
        $this->assertEquals('03PQRST5678K1Z2', $seller->gstin);

        $this->assertEquals('New Owner Name', $sellerUser->name);
        $this->assertEquals('new@example.com', $sellerUser->email);
        $this->assertEquals('9888888888', $sellerUser->phone);

        $this->assertNotNull($bank);
        $this->assertEquals('HDFC Bank', $bank->bank_name);
        $this->assertEquals('50100223344556', $bank->account_no);
        $this->assertEquals('HDFC0001234', $bank->ifsc);

        $this->assertEquals('New ALLZONE Flagship', $store->name);
        $this->assertNotNull($loc);
        $this->assertEquals('Pratapgarh', $loc->city);
        $this->assertEquals('230001', $loc->pincode);
    }

    public function test_non_admin_cannot_update_seller_details(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('customer');

        $sellerUser = User::factory()->create();
        $seller = Seller::create([
            'user_id' => $sellerUser->id,
            'business_name' => 'Protected Store',
            'legal_name' => 'Protected Legal',
            'seller_type' => SellerType::MARKETPLACE,
            'status' => SellerStatus::APPROVED,
        ]);

        $response = $this->actingAs($customer)->put(route('admin.sellers.update', $seller), [
            'business_name' => 'Hacked',
            'legal_name' => 'Hacked',
            'seller_type' => SellerType::MARKETPLACE->value,
            'owner_name' => 'Hacker',
            'email' => 'hack@example.com',
            'phone' => '9999999999',
        ]);

        $response->assertStatus(403);
    }
}

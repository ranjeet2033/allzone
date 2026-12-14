<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\SellerType;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerRegistrationTermsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_seller_register_page_displays_allzone_terms_and_conditions(): void
    {
        $response = $this->get(route('seller.register'));

        $response->assertStatus(200);
        $response->assertSee('ALLZONE Seller Terms &amp; Conditions', false);
        $response->assertSee('1. Introduction to the Platform');
        $response->assertSee('2. Rules for Sellers');
        $response->assertSee('10. Dispute Resolution and Jurisdiction');
        $response->assertSee('Pratapgarh, Uttar Pradesh');
        $response->assertSee('Allahabad High Court');
        $response->assertSee('12. Acceptance of Terms and Conditions');
    }

    public function test_seller_registration_requires_accepting_terms_and_conditions(): void
    {
        $payload = [
            'business_name' => 'Pratapgarh Electronics Hub',
            'owner_name' => 'Amit Verma',
            'seller_type' => SellerType::MARKETPLACE->value,
            'category_focus' => 'Electronics',
            'email' => 'amit.seller@example.com',
            'phone' => '9876543210',
            'password' => 'StrongPass@123',
            'password_confirmation' => 'StrongPass@123',
        ];

        $failResponse = $this->post(route('seller.register'), $payload);
        $failResponse->assertSessionHasErrors('terms_accepted');
        $this->assertDatabaseMissing('users', ['email' => 'amit.seller@example.com']);

        $successResponse = $this->post(route('seller.register'), array_merge($payload, [
            'terms_accepted' => '1',
        ]));

        $successResponse->assertRedirect(route('seller.onboarding'));
        $this->assertDatabaseHas('users', ['email' => 'amit.seller@example.com']);
        $user = User::where('email', 'amit.seller@example.com')->first();
        $this->assertNotNull($user?->seller);
    }
}

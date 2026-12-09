<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellOnAllzoneLandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_sell_on_allzone_landing_page_renders_professional_sections_and_images(): void
    {
        Category::factory()->create(['name' => 'Smartphones', 'parent_id' => null]);

        $response = $this->get(route('sell.on.allzone'));

        $response->assertOk()
            ->assertSee('Bharat Ka Apna Shopping App')
            ->assertSee('Sell Online Across India with')
            ->assertSee('Why sellers choose')
            ->assertSee('Built for')
            ->assertSee('Your Journey')
            ->assertSee('Included in Seller Hub')
            ->assertSee('Unified Seller Hub on Web')
            ->assertSee('We are happy to')
            ->assertSee('images/seller-landing/hero-seller.jpg')
            ->assertSee('images/seller-landing/woman-seller.jpg')
            ->assertSee('images/seller-landing/platform-mockup.jpg')
            ->assertSee('images/seller-landing/support-illustration.jpg')
            ->assertSee('Sell Smartphones Online')
            ->assertDontSee('14 Lakh+')
            ->assertDontSee('0% COMMISSION');
    }

    public function test_seller_landing_inquiry_form_submits_successfully(): void
    {
        $response = $this->post(route('sell.on.allzone.inquiry'), [
            'name' => 'Rajesh Kumar',
            'contact' => '9876543210',
            'topic' => 'Registration & KYC',
            'message' => 'Want to register my electronics store.',
        ]);

        $response->assertRedirect()
            ->assertSessionHas('inquiry_success');
    }
}

<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_home_page_returns_successful_response_and_shows_featured_products(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertViewIs('home');
        $response->assertSee('Light Up');
        $response->assertSee('The Amber Jar');
        $response->assertSee('Celebration Tapers');
        $response->assertSee('The Gifting Box');
    }

    public function test_collection_page_shows_all_products(): void
    {
        $response = $this->get('/collection');

        $response->assertOk();
        $response->assertViewIs('collection');
        $response->assertSee('Explore Our Candles');
        $response->assertSee('The Amber Jar');
        $response->assertSee('Seasonal Rose Edition');
        $response->assertSee('Showing 8 pieces');
    }

    public function test_about_page_returns_successful_response(): void
    {
        $response = $this->get('/about');

        $response->assertOk();
        $response->assertViewIs('about');
        $response->assertSee('Made to Inspire');
    }

    public function test_custom_orders_page_returns_successful_response(): void
    {
        $response = $this->get('/custom-orders');

        $response->assertOk();
        $response->assertViewIs('custom-orders');
        $response->assertSee('Bulk Enquiries');
    }

    public function test_contact_page_returns_successful_response(): void
    {
        $response = $this->get('/contact');

        $response->assertOk();
        $response->assertViewIs('contact');
        $response->assertSee('Send an Enquiry');
        $response->assertSee('Gauteng, South Africa');
    }

    public function test_unknown_page_returns_not_found(): void
    {
        $this->get('/does-not-exist')->assertNotFound();
    }
}

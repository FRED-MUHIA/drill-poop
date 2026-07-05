<?php

namespace Tests\Feature;

use Tests\TestCase;

class ShopTest extends TestCase
{
    public function test_shop_displays_the_product_catalog(): void
    {
        $this->get('/shop')
            ->assertOk()
            ->assertSee('Shop our essentials')
            ->assertSee('18V Cordless Drill Driver');
    }

    public function test_products_can_be_filtered_and_searched(): void
    {
        $this->get('/shop?category=painting')
            ->assertOk()
            ->assertSee('Multi-Surface Paint Kit')
            ->assertDontSee('Compact Circular Saw');

        $this->get('/shop?q=laser')
            ->assertOk()
            ->assertSee('Laser Distance Measurer');
    }

    public function test_product_detail_page_displays_purchase_information(): void
    {
        $this->get('/shop/18v-cordless-drill-driver')
            ->assertOk()
            ->assertSee('18V Cordless Drill Driver')
            ->assertSee('Add to cart');
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get('/shop/not-a-real-product')->assertNotFound();
    }
}

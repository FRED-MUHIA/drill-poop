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
            ->assertSee('Biometric Access Control Kit');
    }

    public function test_products_can_be_filtered_and_searched(): void
    {
        $this->get('/shop?category=starlink-installation')
            ->assertOk()
            ->assertSee('Starlink Mounting Accessories')
            ->assertDontSee('CCTV Camera Installation Kit');

        $this->get('/shop?q=intercom')
            ->assertOk()
            ->assertSee('Gate Intercom System Kit');
    }

    public function test_product_detail_page_displays_purchase_information(): void
    {
        $this->get('/shop/biometric-access-control-kit')
            ->assertOk()
            ->assertSee('Biometric Access Control Kit')
            ->assertSee('Add to cart');
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get('/shop/not-a-real-product')->assertNotFound();
    }
}

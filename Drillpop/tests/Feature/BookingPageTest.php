<?php

namespace Tests\Feature;

use Tests\TestCase;

class BookingPageTest extends TestCase
{
    public function test_booking_page_includes_service_selection(): void
    {
        $this->get('/booking')
            ->assertOk()
            ->assertSee('Select a service')
            ->assertSee('name="service_id"', false);
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_is_staff_login_portal_only_without_booking(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('R&amp;B BARBERSHOP', false);
        $response->assertSee('LOOK SHARP.');
        $response->assertSee('FEEL CONFIDENT.');
        $response->assertSee('PRESS HERE TO LOGIN');
        $response->assertSee(route('login'), false);
        $response->assertSee('images/landing-bg.jpg', false);
        $response->assertDontSee('Book an Appointment');
        $response->assertDontSee('wa.me', false);
        $response->assertDontSee('images/products/', false);
    }
}

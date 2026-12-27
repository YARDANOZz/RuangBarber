<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_renders_with_catalog_and_no_booking_form(): void
    {
        $this->seed();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('RUANG BARBER');
        $response->assertSee('LOOK SHARP.');
        $response->assertSee('FEEL CONFIDENT.');
        $response->assertSee('Matte Clay Pomade');
        $response->assertSee('wa.me', false);
        $response->assertSee('https://maps.app.goo.gl/wg9FApjbnKwrDJni8', false);
        $response->assertSee('5.2362573', false);
        $response->assertSee('Dwi Maulana');
        $response->assertSee('Ramses');
        $response->assertDontSee('<form method="POST" action="' . url('/booking') . '"', false);
    }
}

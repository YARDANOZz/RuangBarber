<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $kapster;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();

        $this->admin = User::where('username', 'admin')->firstOrFail();
        $this->kapster = User::where('username', 'kapster')->firstOrFail();
    }

    public function test_admin_can_open_all_admin_pages(): void
    {
        $product = Product::operational()->firstOrFail();
        $grooming = Product::grooming()->firstOrFail();
        $staff = Staff::firstOrFail();

        $urls = [
            '/dashboard',
            '/account',
            '/master-data',
            '/master-data/operational-items',
            '/master-data/operational-items/create',
            '/master-data/operational-items/'.$product->id_product.'/edit',
            '/master-data/grooming-products',
            '/master-data/grooming-products/create',
            '/master-data/grooming-products/'.$grooming->id_product.'/edit',
            '/master-data/suppliers',
            '/master-data/suppliers/create',
            '/master-data/staff',
            '/master-data/staff/create',
            '/master-data/staff/'.$staff->id_staff.'/edit',
            '/procurements',
            '/procurements/create',
            '/inventory',
            '/inventory/movements',
            '/inventory/'.$product->id_product,
            '/operational-items',
            '/operational-usage',
            '/pos',
            '/sales',
            '/attendance',
            '/attendance/history',
            '/reports',
            '/reports/stock',
            '/reports/sales',
            '/reports/attendance',
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->admin)->get($url)->assertOk()->assertSee('RUANG BARBER');
        }
    }

    public function test_kapster_can_open_own_area_pages(): void
    {
        $urls = [
            '/dashboard',
            '/account',
            '/my-attendance',
            '/operational-items',
            '/operational-usage',
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->kapster)->get($url)->assertOk();
        }
    }

    public function test_kapster_is_forbidden_from_admin_pages(): void
    {
        $product = Product::operational()->firstOrFail();
        $grooming = Product::grooming()->firstOrFail();
        $staff = Staff::firstOrFail();
        $sale = Sale::create([
            'id_user' => $this->admin->id_user,
            'sale_date' => now(),
            'total_amount' => 10000,
            'payment_amount' => 10000,
            'change_amount' => 0,
        ]);

        $urls = [
            '/master-data',
            '/master-data/operational-items',
            '/master-data/operational-items/create',
            '/master-data/operational-items/'.$product->id_product.'/edit',
            '/master-data/grooming-products',
            '/master-data/grooming-products/create',
            '/master-data/grooming-products/'.$grooming->id_product.'/edit',
            '/master-data/suppliers',
            '/master-data/suppliers/create',
            '/master-data/staff',
            '/master-data/staff/create',
            '/master-data/staff/'.$staff->id_staff.'/edit',
            '/procurements',
            '/procurements/create',
            '/inventory',
            '/inventory/movements',
            '/inventory/'.$product->id_product,
            '/pos',
            '/sales',
            '/sales/'.$sale->id_sale,
            '/sales/'.$sale->id_sale.'/receipt',
            '/attendance',
            '/attendance/history',
            '/reports',
            '/reports/stock',
            '/reports/sales',
            '/reports/attendance',
            '/reports/stock/pdf',
            '/reports/sales/pdf',
            '/reports/attendance/pdf',
        ];

        foreach ($urls as $url) {
            $this->actingAs($this->kapster)->get($url)->assertForbidden();
        }
    }

    public function test_kapster_is_forbidden_from_admin_post_endpoints(): void
    {
        $product = Product::operational()->firstOrFail();
        $grooming = Product::grooming()->firstOrFail();

        $this->actingAs($this->kapster)->post('/master-data/operational-items', [])->assertForbidden();
        $this->actingAs($this->kapster)->post('/master-data/grooming-products', [])->assertForbidden();
        $this->actingAs($this->kapster)->post('/master-data/suppliers', [])->assertForbidden();
        $this->actingAs($this->kapster)->post('/master-data/staff', [])->assertForbidden();
        $this->actingAs($this->kapster)->post('/procurements', [])->assertForbidden();
        $this->actingAs($this->kapster)->post('/pos/checkout', [
            'items' => [['product_id' => $grooming->id_product, 'quantity' => 1]],
            'payment_amount' => 999999,
        ])->assertForbidden();
        $this->actingAs($this->kapster)->post('/operational-usage', [
            'product_id' => $product->id_product,
            'quantity' => 1,
        ])->assertRedirect();
    }

    public function test_admin_is_forbidden_from_kapster_only_attendance_actions(): void
    {
        $this->actingAs($this->admin)->get('/my-attendance')->assertForbidden();
        $this->actingAs($this->admin)->post('/my-attendance/check-in')->assertForbidden();
        $this->actingAs($this->admin)->post('/my-attendance/check-out')->assertForbidden();
    }
}

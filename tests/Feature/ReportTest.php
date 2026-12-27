<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Procurement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Staff;
use App\Models\User;
use App\Services\ProcurementService;
use App\Services\SalesService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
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

    private function seedPeriodData(): void
    {
        $product = Product::grooming()->where('current_stock', '>', 3)->firstOrFail();
        app(SalesService::class)->checkout([
            'items' => [['product_id' => $product->id_product, 'quantity' => 1]],
            'payment_amount' => 500000,
        ], $this->admin);

        $operational = Product::operational()->firstOrFail();
        $procurement = app(\App\Services\ProcurementService::class)->create([
            'id_supplier' => \App\Models\Supplier::firstOrFail()->id_supplier,
            'procurement_date' => now()->toDateString(),
            'items' => [
                ['product_id' => $operational->id_product, 'ordered_quantity' => 2, 'purchase_price' => 10000],
            ],
        ], $this->admin);
        $detail = $procurement->details()->firstOrFail();
        app(\App\Services\ProcurementService::class)->receive($procurement->id_procurement, [
            $detail->id_procurement_detail => 2,
        ], $this->admin);

        Attendance::create([
            'id_staff' => $this->kapster->id_staff,
            'attendance_date' => now()->toDateString(),
            'check_in' => now()->setTime(8, 0),
            'check_out' => now()->setTime(16, 30),
            'status' => Attendance::STATUS_DONE,
        ]);
    }

    public function test_report_index_renders_for_admin(): void
    {
        $this->actingAs($this->admin)->get('/reports')
            ->assertOk()
            ->assertSee('Laporan Stok')
            ->assertSee('Laporan Penjualan')
            ->assertSee('Laporan Kehadiran');
    }

    public function test_stock_report_preview_and_pdf(): void
    {
        $this->seedPeriodData();

        $month = now()->month;
        $year = now()->year;

        $this->actingAs($this->admin)->get('/reports/stock?month='.$month.'&year='.$year)
            ->assertOk()
            ->assertSee('Rekapitulasi Stok per Barang')
            ->assertSee('Daftar Mutasi Stok');

        $pdf = $this->actingAs($this->admin)->get('/reports/stock/pdf?month='.$month.'&year='.$year);
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->assertStringContainsString('laporan-stok-'.$year.'-'.sprintf('%02d', $month).'.pdf', $pdf->headers->get('content-disposition'));
    }

    public function test_sales_report_preview_and_pdf(): void
    {
        $this->seedPeriodData();

        $month = now()->month;
        $year = now()->year;

        $this->actingAs($this->admin)->get('/reports/sales?month='.$month.'&year='.$year)
            ->assertOk()
            ->assertSee('Rincian Penjualan')
            ->assertSee('Produk Terlaris');

        $pdf = $this->actingAs($this->admin)->get('/reports/sales/pdf?month='.$month.'&year='.$year);
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->assertStringContainsString('laporan-penjualan-'.$year.'-'.sprintf('%02d', $month).'.pdf', $pdf->headers->get('content-disposition'));
    }

    public function test_attendance_report_preview_and_pdf(): void
    {
        $this->seedPeriodData();

        $month = now()->month;
        $year = now()->year;

        $this->actingAs($this->admin)->get('/reports/attendance?month='.$month.'&year='.$year)
            ->assertOk()
            ->assertSee('Rekap Bulanan per Staf')
            ->assertSee('Rincian Kehadiran')
            ->assertSee('Fajar Nugroho');

        $pdf = $this->actingAs($this->admin)->get('/reports/attendance/pdf?month='.$month.'&year='.$year);
        $pdf->assertOk();
        $this->assertStringContainsString('application/pdf', $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        $this->assertStringContainsString('laporan-kehadiran-'.$year.'-'.sprintf('%02d', $month).'.pdf', $pdf->headers->get('content-disposition'));
    }

    public function test_reports_render_empty_period_gracefully(): void
    {
        $past = now()->subYear()->setMonth(1);

        foreach (['stock', 'sales', 'attendance'] as $type) {
            $this->actingAs($this->admin)
                ->get('/reports/'.$type.'?month='.$past->month.'&year='.$past->year)
                ->assertOk();

            $pdf = $this->actingAs($this->admin)->get('/reports/'.$type.'/pdf?month='.$past->month.'&year='.$past->year);
            $pdf->assertOk();
            $this->assertStringStartsWith('%PDF', $pdf->getContent());
        }
    }

    public function test_reports_are_admin_only(): void
    {
        foreach (['stock', 'sales', 'attendance'] as $type) {
            $this->actingAs($this->kapster)->get('/reports/'.$type)->assertForbidden();
            $this->actingAs($this->kapster)->get('/reports/'.$type.'/pdf')->assertForbidden();
        }

        $this->actingAs($this->kapster)->get('/reports')->assertForbidden();
    }
}

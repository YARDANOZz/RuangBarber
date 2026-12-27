<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Procurement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Staff;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function availableYears(): array
    {
        $years = collect([now()->year]);

        $years = $years->merge(
            StockMovement::query()->whereNotNull('created_at')
                ->selectRaw('YEAR(created_at) as year')->distinct()->pluck('year')
        );
        $years = $years->merge(
            Sale::query()->selectRaw('YEAR(sale_date) as year')->distinct()->pluck('year')
        );
        $years = $years->merge(
            Attendance::query()->selectRaw('YEAR(attendance_date) as year')->distinct()->pluck('year')
        );
        $years = $years->merge(
            Procurement::query()->selectRaw('YEAR(procurement_date) as year')->distinct()->pluck('year')
        );

        return $years->filter()->map(fn ($year) => (int) $year)->unique()->sortDesc()->values()->all();
    }

    /**
     * @return array{0: int, 1: int}
     */
    public function resolvePeriod(?int $month, ?int $year): array
    {
        $month = $month ?: (int) now()->month;
        $year = $year ?: (int) now()->year;

        return [max(1, min(12, $month)), max(2000, min(2100, $year))];
    }

    public function periodLabel(int $month, int $year): string
    {
        return (self::MONTHS[$month] ?? $month).' '.$year;
    }

    public function stockReport(int $month, int $year): array
    {
        $start = Carbon::create($year, $month, 1, 0, 0, 0)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $products = Product::withTrashed()->orderBy('product_name')->get();

        $periodTotals = StockMovement::query()
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw('id_product, movement_type, SUM(quantity) as total')
            ->groupBy('id_product', 'movement_type')
            ->get()
            ->groupBy('id_product')
            ->map(fn (Collection $rows) => $rows->pluck('total', 'movement_type'));

        $netAfter = StockMovement::query()
            ->where('created_at', '>', $end)
            ->selectRaw(
                'id_product, SUM(CASE WHEN movement_type = ? THEN quantity ELSE -quantity END) as net',
                [StockMovement::TYPE_IN]
            )
            ->groupBy('id_product')
            ->pluck('net', 'id_product');

        $rows = [];
        $totals = [
            'opening' => 0,
            'in' => 0,
            'out' => 0,
            'out_operational' => 0,
            'out_sales' => 0,
            'closing' => 0,
        ];

        foreach ($products as $product) {
            $byType = $periodTotals->get($product->id_product, collect());
            $masuk = (int) $byType->get(StockMovement::TYPE_IN, 0);
            $keluarOperasional = (int) $byType->get(StockMovement::TYPE_OUT, 0);
            $penjualan = (int) $byType->get(StockMovement::TYPE_SALE, 0);
            $keluar = $keluarOperasional + $penjualan;

            $closing = (int) round((float) $product->current_stock - (float) ($netAfter[$product->id_product] ?? 0));
            $opening = $closing - $masuk + $keluar;

            $rows[] = [
                'product' => $product,
                'opening' => $opening,
                'in' => $masuk,
                'out' => $keluar,
                'out_operational' => $keluarOperasional,
                'out_sales' => $penjualan,
                'closing' => $closing,
            ];

            $totals['opening'] += $opening;
            $totals['in'] += $masuk;
            $totals['out'] += $keluar;
            $totals['out_operational'] += $keluarOperasional;
            $totals['out_sales'] += $penjualan;
            $totals['closing'] += $closing;
        }

        $movements = StockMovement::with(['product', 'user'])
            ->whereBetween('created_at', [$start, $end])
            ->orderBy('created_at')
            ->orderBy('id_movement')
            ->get();

        return [
            'type' => 'stock',
            'month' => $month,
            'year' => $year,
            'period_label' => $this->periodLabel($month, $year),
            'start' => $start,
            'end' => $end,
            'rows' => $rows,
            'totals' => $totals,
            'movements' => $movements,
            'generated_at' => now(),
        ];
    }

    public function salesReport(int $month, int $year): array
    {
        $start = Carbon::create($year, $month, 1, 0, 0, 0)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $sales = Sale::with(['user', 'details.product'])
            ->whereBetween('sale_date', [$start, $end])
            ->orderBy('sale_date')
            ->orderBy('id_sale')
            ->get();

        $rows = [];

        foreach ($sales as $sale) {
            foreach ($sale->details as $detail) {
                $rows[] = [
                    'sale' => $sale,
                    'code' => $sale->code,
                    'sale_date' => $sale->sale_date,
                    'product_name' => $detail->product?->product_name ?? 'Produk dihapus',
                    'quantity' => $detail->quantity,
                    'selling_price' => (float) $detail->selling_price,
                    'subtotal' => (float) $detail->subtotal,
                ];
            }
        }

        $summary = [
            'transactions' => $sales->count(),
            'items' => (int) $sales->sum(fn (Sale $sale) => $sale->details->sum('quantity')),
            'revenue' => (float) $sales->sum('total_amount'),
        ];

        $bestSellers = $sales->flatMap(fn (Sale $sale) => $sale->details)
            ->groupBy('id_product')
            ->map(function (Collection $details) {
                return [
                    'product_name' => $details->first()->product?->product_name ?? 'Produk dihapus',
                    'quantity' => (int) $details->sum('quantity'),
                    'subtotal' => (float) $details->sum('subtotal'),
                ];
            })
            ->sortByDesc('quantity')
            ->take(5)
            ->values();

        return [
            'type' => 'sales',
            'month' => $month,
            'year' => $year,
            'period_label' => $this->periodLabel($month, $year),
            'start' => $start,
            'end' => $end,
            'sales' => $sales,
            'rows' => $rows,
            'summary' => $summary,
            'best_sellers' => $bestSellers,
            'generated_at' => now(),
        ];
    }

    public function attendanceReport(int $month, int $year): array
    {
        $start = Carbon::create($year, $month, 1, 0, 0, 0)->startOfDay();
        $end = $start->copy()->endOfMonth()->endOfDay();

        $attendances = Attendance::with('staff')
            ->whereBetween('attendance_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('attendance_date')
            ->orderBy('id_staff')
            ->get();

        $staffList = Staff::withTrashed()->orderBy('staff_name')->get();

        $recap = $staffList->map(function (Staff $staff) use ($attendances) {
            $rows = $attendances->where('id_staff', $staff->id_staff);

            $minutes = (int) $rows->sum(function (Attendance $attendance) {
                if (! $attendance->check_in || ! $attendance->check_out) {
                    return 0;
                }

                return (int) $attendance->check_in->diffInMinutes($attendance->check_out);
            });

            $hours = intdiv($minutes, 60);
            $rest = $minutes % 60;

            return [
                'staff' => $staff,
                'days' => $rows->count(),
                'completed' => $rows->where('status', Attendance::STATUS_DONE)->count(),
                'minutes' => $minutes,
                'duration_label' => $hours > 0 ? "{$hours} jam {$rest} menit" : "{$rest} menit",
            ];
        })->values();

        return [
            'type' => 'attendance',
            'month' => $month,
            'year' => $year,
            'period_label' => $this->periodLabel($month, $year),
            'start' => $start,
            'end' => $end,
            'rows' => $attendances,
            'recap' => $recap,
            'summary' => [
                'records' => $attendances->count(),
                'staff_present' => $recap->where('days', '>', 0)->count(),
                'completed' => $attendances->where('status', Attendance::STATUS_DONE)->count(),
            ],
            'generated_at' => now(),
        ];
    }
}

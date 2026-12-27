<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sale::query()->with('user')->withSum('details', 'quantity');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                if (preg_match('/^(?:TRX-\d{4}-)?(\d+)$/i', $search, $matches)) {
                    $q->orWhere('id_sale', (int) $matches[1]);
                }

                $q->orWhereHas('user', fn ($u) => $u->where('full_name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('date')) {
            try {
                $date = Carbon::parse((string) $request->input('date'))->toDateString();
                $query->whereDate('sale_date', $date);
            } catch (\Throwable $e) {
                // abaikan format tanggal yang tidak valid
            }
        }

        $sales = $query->orderByDesc('sale_date')->orderByDesc('id_sale')->paginate(10)->withQueryString();

        $today = [
            'transactions' => Sale::whereDate('sale_date', now()->toDateString())->count(),
            'revenue' => (float) Sale::whereDate('sale_date', now()->toDateString())->sum('total_amount'),
        ];

        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $month = [
            'transactions' => Sale::whereBetween('sale_date', [$monthStart.' 00:00:00', $monthEnd.' 23:59:59'])->count(),
            'revenue' => (float) Sale::whereBetween('sale_date', [$monthStart.' 00:00:00', $monthEnd.' 23:59:59'])->sum('total_amount'),
        ];

        return view('sales.index', compact('sales', 'today', 'month'));
    }

    public function show(Sale $sale): View
    {
        $sale->load(['user', 'details.product']);

        return view('sales.show', compact('sale'));
    }

    public function receipt(Sale $sale): View
    {
        $sale->load(['user', 'details.product']);

        return view('sales.receipt', [
            'sale' => $sale,
            'rb' => config('ruangbarber'),
        ]);
    }
}

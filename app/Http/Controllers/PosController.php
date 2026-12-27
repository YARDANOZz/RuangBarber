<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaleRequest;
use App\Models\Product;
use App\Models\Sale;
use App\Services\SalesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(): View
    {
        $products = Product::grooming()
            ->active()
            ->where('current_stock', '>', 0)
            ->whereNotNull('selling_price')
            ->orderBy('product_name')
            ->get();

        $categories = $products->pluck('category')->filter()->unique()->sort()->values();

        $todaySales = Sale::whereDate('sale_date', now()->toDateString())
            ->selectRaw('COUNT(*) as total_transactions, COALESCE(SUM(total_amount), 0) as total_amount')
            ->first();

        $recentSales = Sale::with('user')->orderByDesc('id_sale')->limit(5)->get();

        return view('pos.index', compact('products', 'categories', 'todaySales', 'recentSales'));
    }

    public function checkout(SaleRequest $request, SalesService $salesService): JsonResponse|RedirectResponse
    {
        $sale = $salesService->checkout($request->validated(), $request->user());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi '.$sale->code.' berhasil disimpan.',
                'sale_id' => $sale->id_sale,
                'sale_code' => $sale->code,
                'receipt_url' => route('sales.receipt', $sale),
                'detail_url' => route('sales.show', $sale),
            ]);
        }

        return redirect()
            ->route('sales.receipt', $sale)
            ->with('success', 'Transaksi '.$sale->code.' berhasil disimpan.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\OperationalUsageRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperationalUsageController extends Controller
{
    public function items(Request $request): View
    {
        $query = Product::operational();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('stock')) {
            $stock = $request->input('stock');

            if ($stock === 'low') {
                $query->lowStock();
            } elseif ($stock === 'out') {
                $query->where('current_stock', '<=', 0);
            } elseif ($stock === 'normal') {
                $query->whereColumn('current_stock', '>', 'minimum_stock');
            }
        }

        $items = $query->orderBy('product_name')->paginate(10)->withQueryString();

        return view('operational-items.index', compact('items'));
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $items = Product::operational()->active()->orderBy('product_name')->get();

        $historyQuery = StockMovement::with(['product', 'user'])
            ->where('movement_type', StockMovement::TYPE_OUT)
            ->where('reference_type', 'operasional');

        if ($user->isKapster()) {
            $historyQuery->where('id_user', $user->id_user);
        }

        $history = $historyQuery->orderByDesc('id_movement')->paginate(10)->withQueryString();

        $todayQuery = StockMovement::where('movement_type', StockMovement::TYPE_OUT)
            ->where('reference_type', 'operasional')
            ->whereDate('created_at', now()->toDateString());

        if ($user->isKapster()) {
            $todayQuery->where('id_user', $user->id_user);
        }

        $todaySummary = [
            'records' => (clone $todayQuery)->count(),
            'quantity' => (int) $todayQuery->sum('quantity'),
        ];

        return view('operational-usage.index', compact('items', 'history', 'todaySummary'));
    }

    public function store(OperationalUsageRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $movement = $inventoryService->recordOperationalUsage($request->validated(), $request->user());
        $movement->load('product');

        return redirect()
            ->route('operational-usage.index')
            ->with('success', 'Pemakaian '.$movement->product->product_name.' sebanyak '.$movement->quantity.' '.$movement->product->unit.' berhasil dicatat.');
    }
}

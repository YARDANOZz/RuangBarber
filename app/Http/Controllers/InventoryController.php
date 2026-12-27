<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");

                if (preg_match('/^(?:BRG-|PRD-)?(\d+)$/i', $search, $matches)) {
                    $q->orWhere('id_product', (int) $matches[1]);
                }
            });
        }

        if ($request->filled('type') && in_array($request->input('type'), [Product::TYPE_OPERASIONAL, Product::TYPE_GROOMING], true)) {
            $query->where('product_type', $request->input('type'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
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

        $products = $query->orderBy('product_name')->paginate(10)->withQueryString();

        $categories = Product::query()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $stats = [
            'total_products' => Product::count(),
            'total_operational' => Product::operational()->count(),
            'total_grooming' => Product::grooming()->count(),
            'total_stock' => (int) Product::sum('current_stock'),
            'low_stock' => Product::lowStock()->count(),
            'out_of_stock' => Product::where('current_stock', '<=', 0)->count(),
        ];

        return view('inventory.index', compact('products', 'categories', 'stats'));
    }

    public function show(Product $product): View
    {
        $movements = $product->stockMovements()
            ->with('user')
            ->orderByDesc('id_movement')
            ->paginate(10)
            ->withQueryString();

        $summary = [
            'in' => (int) $product->stockMovements()->where('movement_type', StockMovement::TYPE_IN)->sum('quantity'),
            'out' => (int) $product->stockMovements()->where('movement_type', StockMovement::TYPE_OUT)->sum('quantity'),
            'sales' => (int) $product->stockMovements()->where('movement_type', StockMovement::TYPE_SALE)->sum('quantity'),
        ];

        return view('inventory.show', compact('product', 'movements', 'summary'));
    }

    public function movements(Request $request): View
    {
        $query = StockMovement::query()->with(['product', 'user']);

        if ($request->filled('type') && in_array($request->input('type'), [
            StockMovement::TYPE_IN,
            StockMovement::TYPE_OUT,
            StockMovement::TYPE_SALE,
        ], true)) {
            $query->where('movement_type', $request->input('type'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($p) => $p->withTrashed()->where('product_name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($u) => $u->where('full_name', 'like', "%{$search}%"));
            });
        }

        $movements = $query->orderByDesc('id_movement')->paginate(15)->withQueryString();

        $typeCounts = [
            StockMovement::TYPE_IN => StockMovement::where('movement_type', StockMovement::TYPE_IN)->count(),
            StockMovement::TYPE_OUT => StockMovement::where('movement_type', StockMovement::TYPE_OUT)->count(),
            StockMovement::TYPE_SALE => StockMovement::where('movement_type', StockMovement::TYPE_SALE)->count(),
        ];

        return view('inventory.movements', compact('movements', 'typeCounts'));
    }
}

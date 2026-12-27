<?php

namespace App\Http\Controllers;

use App\Http\Requests\OperationalItemRequest;
use App\Models\Product;
use App\Models\Procurement;
use App\Models\ProcurementDetail;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OperationalItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::operational();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");

                if (preg_match('/^(?:BRG-)?(\d+)$/i', $search, $matches)) {
                    $q->orWhere('id_product', (int) $matches[1]);
                }
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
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

        $categories = Product::operational()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('master-data.operational-items.index', compact('items', 'categories'));
    }

    public function create(): View
    {
        $product = new Product([
            'status' => 'active',
            'unit' => 'Pcs',
            'minimum_stock' => 0,
            'current_stock' => 0,
        ]);

        return view('master-data.operational-items.form', [
            'product' => $product,
            'mode' => 'create',
        ]);
    }

    public function store(OperationalItemRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validated();
        $initialStock = (int) $data['current_stock'];

        DB::transaction(function () use ($data, $initialStock, $request, $inventoryService) {
            $product = Product::create([
                'product_name' => $data['product_name'],
                'product_type' => Product::TYPE_OPERASIONAL,
                'category' => $data['category'] ?? null,
                'description' => $data['description'] ?? null,
                'unit' => $data['unit'],
                'purchase_price' => $data['purchase_price'],
                'selling_price' => null,
                'current_stock' => $initialStock,
                'minimum_stock' => $data['minimum_stock'],
                'photo' => null,
                'status' => $data['status'],
            ]);

            $inventoryService->recordInitialStock($product, $initialStock, $request->user());
        });

        return redirect()->route('operational-items.index')->with('success', 'Barang operasional berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $this->ensureOperational($product);

        return view('master-data.operational-items.form', [
            'product' => $product,
            'mode' => 'edit',
        ]);
    }

    public function update(OperationalItemRequest $request, Product $product): RedirectResponse
    {
        $this->ensureOperational($product);

        $data = $request->validated();

        $product->update([
            'product_name' => $data['product_name'],
            'category' => $data['category'] ?? null,
            'description' => $data['description'] ?? null,
            'unit' => $data['unit'],
            'purchase_price' => $data['purchase_price'],
            'minimum_stock' => $data['minimum_stock'],
            'status' => $data['status'],
        ]);

        return redirect()->route('operational-items.index')->with('success', 'Barang operasional berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->ensureOperational($product);

        $hasPendingProcurement = ProcurementDetail::where('id_product', $product->id_product)
            ->whereHas('procurement', fn ($query) => $query->where('status', '!=', Procurement::STATUS_RECEIVED))
            ->exists();

        if ($hasPendingProcurement) {
            return back()->with('error', 'Barang tidak dapat dihapus karena masih ada pengadaan yang belum diterima.');
        }

        $product->delete();

        return redirect()->route('operational-items.index')->with('success', 'Barang operasional berhasil dihapus.');
    }

    private function ensureOperational(Product $product): void
    {
        abort_unless($product->product_type === Product::TYPE_OPERASIONAL, 404);
    }
}

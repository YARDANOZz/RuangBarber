<?php

namespace App\Http\Controllers;

use App\Http\Requests\GroomingProductRequest;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GroomingProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::grooming();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");

                if (preg_match('/^(?:PRD-)?(\d+)$/i', $search, $matches)) {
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

        $products = $query->orderBy('product_name')->paginate(9)->withQueryString();

        $categories = Product::grooming()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('master-data.grooming-products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $product = new Product([
            'status' => 'active',
            'unit' => 'Jar',
            'minimum_stock' => 0,
            'current_stock' => 0,
        ]);

        return view('master-data.grooming-products.form', [
            'product' => $product,
            'mode' => 'create',
        ]);
    }

    public function store(GroomingProductRequest $request, InventoryService $inventoryService): RedirectResponse
    {
        $data = $request->validated();
        $initialStock = (int) $data['current_stock'];
        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('products', 'public')
            : null;

        DB::transaction(function () use ($data, $initialStock, $photoPath, $request, $inventoryService) {
            $product = Product::create([
                'product_name' => $data['product_name'],
                'product_type' => Product::TYPE_GROOMING,
                'category' => $data['category'] ?? null,
                'description' => $data['description'] ?? null,
                'unit' => $data['unit'],
                'purchase_price' => $data['purchase_price'],
                'selling_price' => $data['selling_price'],
                'current_stock' => $initialStock,
                'minimum_stock' => $data['minimum_stock'],
                'photo' => $photoPath,
                'status' => $data['status'],
            ]);

            $inventoryService->recordInitialStock($product, $initialStock, $request->user());
        });

        return redirect()->route('grooming-products.index')->with('success', 'Produk grooming berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $this->ensureGrooming($product);

        return view('master-data.grooming-products.form', [
            'product' => $product,
            'mode' => 'edit',
        ]);
    }

    public function update(GroomingProductRequest $request, Product $product): RedirectResponse
    {
        $this->ensureGrooming($product);

        $data = $request->validated();
        $oldPhoto = $product->photo;
        $newPhoto = $oldPhoto;

        if ($request->hasFile('photo')) {
            $newPhoto = $request->file('photo')->store('products', 'public');
            $this->deleteStoredPhoto($oldPhoto);
        } elseif ($request->boolean('remove_photo')) {
            $newPhoto = null;
            $this->deleteStoredPhoto($oldPhoto);
        }

        $product->update([
            'product_name' => $data['product_name'],
            'category' => $data['category'] ?? null,
            'description' => $data['description'] ?? null,
            'unit' => $data['unit'],
            'purchase_price' => $data['purchase_price'],
            'selling_price' => $data['selling_price'],
            'minimum_stock' => $data['minimum_stock'],
            'photo' => $newPhoto,
            'status' => $data['status'],
        ]);

        return redirect()->route('grooming-products.index')->with('success', 'Produk grooming berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->ensureGrooming($product);

        $this->deleteStoredPhoto($product->photo);
        $product->delete();

        return redirect()->route('grooming-products.index')->with('success', 'Produk grooming berhasil dihapus.');
    }

    private function ensureGrooming(Product $product): void
    {
        abort_unless($product->product_type === Product::TYPE_GROOMING, 404);
    }

    private function deleteStoredPhoto(?string $photo): void
    {
        if ($photo && str_starts_with($photo, 'products/')) {
            Storage::disk('public')->delete($photo);
        }
    }
}

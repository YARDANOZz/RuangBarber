<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function recordInitialStock(Product $product, int $quantity, User $user): void
    {
        if ($quantity <= 0) {
            return;
        }

        StockMovement::create([
            'id_product' => $product->id_product,
            'id_user' => $user->id_user,
            'movement_type' => StockMovement::TYPE_IN,
            'quantity' => $quantity,
            'reference_type' => 'stok_awal',
            'reference_id' => null,
            'notes' => 'Stok awal saat data dibuat',
        ]);
    }

    public function recordOperationalUsage(array $data, User $user): StockMovement
    {
        return DB::transaction(function () use ($data, $user) {
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();

            if ($product->product_type !== Product::TYPE_OPERASIONAL) {
                throw ValidationException::withMessages([
                    'product_id' => 'Barang yang dipilih bukan barang operasional.',
                ]);
            }

            if ($product->status !== 'active') {
                throw ValidationException::withMessages([
                    'product_id' => 'Barang operasional ini berstatus nonaktif.',
                ]);
            }

            $quantity = (int) $data['quantity'];

            if ($quantity > $product->current_stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak mencukupi. Stok tersedia: {$product->current_stock} {$product->unit}.",
                ]);
            }

            $product->decrement('current_stock', $quantity);

            return StockMovement::create([
                'id_product' => $product->id_product,
                'id_user' => $user->id_user,
                'movement_type' => StockMovement::TYPE_OUT,
                'quantity' => $quantity,
                'reference_type' => 'operasional',
                'reference_id' => null,
                'notes' => $data['notes'] ?? 'Pemakaian operasional',
            ]);
        });
    }
}

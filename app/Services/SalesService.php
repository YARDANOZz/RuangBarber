<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesService
{
    public function checkout(array $data, User $user): Sale
    {
        return DB::transaction(function () use ($data, $user) {
            $items = collect($data['items'])
                ->groupBy('product_id')
                ->map(fn ($group, $productId) => [
                    'product_id' => (int) $productId,
                    'quantity' => (int) $group->sum('quantity'),
                ])
                ->sortBy('product_id')
                ->values();

            $products = Product::whereIn('id_product', $items->pluck('product_id'))
                ->orderBy('id_product')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_product');

            $lines = [];
            $total = 0.0;

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'items' => 'Produk tidak ditemukan.',
                    ]);
                }

                if ($product->product_type !== Product::TYPE_GROOMING) {
                    throw ValidationException::withMessages([
                        'items' => "{$product->product_name} bukan produk grooming dan tidak dapat dijual melalui POS.",
                    ]);
                }

                if ($product->status !== 'active') {
                    throw ValidationException::withMessages([
                        'items' => "{$product->product_name} berstatus nonaktif dan tidak dapat dijual.",
                    ]);
                }

                if ($product->selling_price === null) {
                    throw ValidationException::withMessages([
                        'items' => "Harga jual {$product->product_name} belum diatur.",
                    ]);
                }

                if ($item['quantity'] > $product->current_stock) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->product_name} tidak mencukupi (tersedia {$product->current_stock}).",
                    ]);
                }

                $price = (float) $product->selling_price;
                $subtotal = round($item['quantity'] * $price, 2);
                $total += $subtotal;

                $lines[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'selling_price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $payment = round((float) $data['payment_amount'], 2);

            if ($payment < $total) {
                throw ValidationException::withMessages([
                    'payment_amount' => 'Jumlah pembayaran kurang dari total belanja (Rp '.number_format($total, 0, ',', '.').').',
                ]);
            }

            $sale = Sale::create([
                'id_user' => $user->id_user,
                'sale_date' => now(),
                'total_amount' => $total,
                'payment_amount' => $payment,
                'change_amount' => round($payment - $total, 2),
            ]);

            foreach ($lines as $line) {
                SaleDetail::create([
                    'id_sale' => $sale->id_sale,
                    'id_product' => $line['product']->id_product,
                    'quantity' => $line['quantity'],
                    'selling_price' => $line['selling_price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['product']->decrement('current_stock', $line['quantity']);

                StockMovement::create([
                    'id_product' => $line['product']->id_product,
                    'id_user' => $user->id_user,
                    'movement_type' => StockMovement::TYPE_SALE,
                    'quantity' => $line['quantity'],
                    'reference_type' => 'penjualan',
                    'reference_id' => $sale->id_sale,
                    'notes' => 'Penjualan '.$sale->code,
                ]);
            }

            return $sale->load(['user', 'details.product']);
        });
    }
}

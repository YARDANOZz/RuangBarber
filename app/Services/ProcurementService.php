<?php

namespace App\Services;

use App\Models\Procurement;
use App\Models\ProcurementDetail;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProcurementService
{
    public function create(array $data, User $user): Procurement
    {
        return DB::transaction(function () use ($data, $user) {
            $items = array_values($data['items']);
            $productIds = collect($items)->pluck('product_id')->map(fn ($id) => (int) $id)->unique()->values();

            $products = Product::whereIn('id_product', $productIds)->get()->keyBy('id_product');

            foreach ($items as $index => $item) {
                $product = $products->get((int) $item['product_id']);

                if (! $product) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_id" => 'Barang tidak ditemukan.',
                    ]);
                }

                if ($product->product_type !== Product::TYPE_OPERASIONAL) {
                    throw ValidationException::withMessages([
                        "items.{$index}.product_id" => 'Pengadaan hanya berlaku untuk barang operasional.',
                    ]);
                }
            }

            $procurement = Procurement::create([
                'id_supplier' => $data['id_supplier'],
                'id_user' => $user->id_user,
                'procurement_date' => $data['procurement_date'],
                'status' => Procurement::STATUS_PENDING,
                'received_at' => null,
            ]);

            foreach ($items as $item) {
                ProcurementDetail::create([
                    'id_procurement' => $procurement->id_procurement,
                    'id_product' => $item['product_id'],
                    'ordered_quantity' => (int) $item['ordered_quantity'],
                    'received_quantity' => 0,
                    'purchase_price' => $item['purchase_price'],
                ]);
            }

            return $procurement->load(['supplier', 'user', 'details.product']);
        });
    }

    /**
     * @param  array<int|string, int|string|null>  $received  Jumlah diterima per id_procurement_detail
     */
    public function receive(int $procurementId, array $received, User $user): Procurement
    {
        return DB::transaction(function () use ($procurementId, $received, $user) {
            $procurement = Procurement::whereKey($procurementId)->lockForUpdate()->firstOrFail();

            if ($procurement->status === Procurement::STATUS_RECEIVED) {
                throw ValidationException::withMessages([
                    'received' => 'Pengadaan ini sudah diterima seluruhnya.',
                ]);
            }

            $details = ProcurementDetail::with('product')
                ->where('id_procurement', $procurement->id_procurement)
                ->orderBy('id_procurement_detail')
                ->get();

            $quantities = [];
            $totalReceiving = 0;

            foreach ($details as $detail) {
                $qty = (int) ($received[$detail->id_procurement_detail] ?? 0);

                if ($qty < 0) {
                    throw ValidationException::withMessages([
                        "received.{$detail->id_procurement_detail}" => 'Jumlah diterima tidak boleh negatif.',
                    ]);
                }

                if ($qty > $detail->remaining_quantity) {
                    $name = $detail->product?->product_name ?? 'barang';

                    throw ValidationException::withMessages([
                        "received.{$detail->id_procurement_detail}" => "Jumlah diterima untuk {$name} melebihi sisa pesanan ({$detail->remaining_quantity}).",
                    ]);
                }

                $quantities[$detail->id_procurement_detail] = $qty;
                $totalReceiving += $qty;
            }

            if ($totalReceiving <= 0) {
                throw ValidationException::withMessages([
                    'received' => 'Masukkan minimal satu jumlah barang yang diterima.',
                ]);
            }

            $productIds = $details->pluck('id_product')->unique()->sort()->values();
            $products = Product::whereIn('id_product', $productIds)
                ->orderBy('id_product')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_product');

            foreach ($details as $detail) {
                $qty = $quantities[$detail->id_procurement_detail];

                if ($qty <= 0) {
                    continue;
                }

                $product = $products->get($detail->id_product);

                if (! $product) {
                    throw ValidationException::withMessages([
                        'received' => 'Barang '.($detail->product?->product_name ?? '').' sudah dihapus sehingga tidak dapat diterima.',
                    ]);
                }

                $product->increment('current_stock', $qty);

                StockMovement::create([
                    'id_product' => $product->id_product,
                    'id_user' => $user->id_user,
                    'movement_type' => StockMovement::TYPE_IN,
                    'quantity' => $qty,
                    'reference_type' => 'pengadaan',
                    'reference_id' => $procurement->id_procurement,
                    'notes' => 'Penerimaan pengadaan '.$procurement->code,
                ]);

                $detail->received_quantity += $qty;
                $detail->save();
            }

            $details->each(fn (ProcurementDetail $detail) => $detail->refresh());

            $fullyReceived = $details->every(
                fn (ProcurementDetail $detail) => $detail->received_quantity >= $detail->ordered_quantity
            );

            $procurement->status = $fullyReceived ? Procurement::STATUS_RECEIVED : Procurement::STATUS_PARTIAL;
            $procurement->received_at = now();
            $procurement->save();

            return $procurement->load(['supplier', 'user', 'details.product']);
        });
    }
}

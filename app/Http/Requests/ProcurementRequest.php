<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProcurementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_supplier' => [
                'required',
                'integer',
                Rule::exists('suppliers', 'id_supplier')->whereNull('deleted_at'),
            ],
            'procurement_date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id_product')->whereNull('deleted_at'),
            ],
            'items.*.ordered_quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.purchase_price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'id_supplier' => 'pemasok',
            'procurement_date' => 'tanggal pengadaan',
            'items' => 'daftar barang',
            'items.*.product_id' => 'barang',
            'items.*.ordered_quantity' => 'jumlah pesanan',
            'items.*.purchase_price' => 'harga beli',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Tambahkan minimal satu barang untuk pengadaan.',
            'items.min' => 'Tambahkan minimal satu barang untuk pengadaan.',
            'items.*.product_id.distinct' => 'Barang yang sama tidak boleh dipilih lebih dari sekali.',
            'items.*.product_id.required' => 'Barang wajib dipilih pada setiap baris.',
            'items.*.ordered_quantity.required' => 'Jumlah pesanan wajib diisi.',
            'items.*.ordered_quantity.min' => 'Jumlah pesanan minimal 1.',
            'items.*.purchase_price.required' => 'Harga beli wajib diisi.',
            'items.*.purchase_price.min' => 'Harga beli tidak boleh negatif.',
        ];
    }
}

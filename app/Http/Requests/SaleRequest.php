<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id_product')->whereNull('deleted_at'),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'payment_amount' => ['required', 'numeric', 'min:0', 'max:9999999999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'items' => 'keranjang belanja',
            'items.*.product_id' => 'produk',
            'items.*.quantity' => 'jumlah',
            'payment_amount' => 'jumlah pembayaran',
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Keranjang belanja masih kosong.',
            'items.*.product_id.distinct' => 'Produk yang sama tidak boleh muncul lebih dari sekali.',
            'items.*.quantity.required' => 'Jumlah produk wajib diisi.',
            'items.*.quantity.min' => 'Jumlah produk minimal 1.',
            'payment_amount.required' => 'Jumlah pembayaran wajib diisi.',
            'payment_amount.min' => 'Jumlah pembayaran tidak boleh negatif.',
        ];
    }
}

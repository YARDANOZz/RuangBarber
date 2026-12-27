<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OperationalItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => ['required', 'string', 'max:150'],
            'category' => ['nullable', 'string', 'max:80'],
            'unit' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1000'],
            'purchase_price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'current_stock' => $this->isMethod('post')
                ? ['required', 'integer', 'min:0', 'max:1000000']
                : ['nullable', 'integer', 'min:0', 'max:1000000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }

    public function attributes(): array
    {
        return [
            'product_name' => 'nama barang',
            'category' => 'kategori',
            'unit' => 'satuan',
            'description' => 'deskripsi',
            'purchase_price' => 'harga beli',
            'minimum_stock' => 'stok minimum',
            'current_stock' => 'stok awal',
            'status' => 'status',
        ];
    }

    public function messages(): array
    {
        return [
            'current_stock.required' => 'Stok awal wajib diisi.',
        ];
    }
}

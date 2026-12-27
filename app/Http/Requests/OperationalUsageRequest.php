<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OperationalUsageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => [
                'required',
                'integer',
                Rule::exists('products', 'id_product')->whereNull('deleted_at'),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'product_id' => 'barang operasional',
            'quantity' => 'jumlah pemakaian',
            'notes' => 'catatan',
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'Barang operasional wajib dipilih.',
            'quantity.required' => 'Jumlah pemakaian wajib diisi.',
            'quantity.min' => 'Jumlah pemakaian minimal 1.',
        ];
    }
}

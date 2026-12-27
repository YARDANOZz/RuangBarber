<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GroomingProductRequest extends FormRequest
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
            'description' => ['nullable', 'string', 'max:2000'],
            'unit' => ['required', 'string', 'max:30'],
            'purchase_price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'selling_price' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'minimum_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'current_stock' => $this->isMethod('post')
                ? ['required', 'integer', 'min:0', 'max:1000000']
                : ['nullable', 'integer', 'min:0', 'max:1000000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'product_name' => 'nama produk',
            'category' => 'kategori',
            'description' => 'deskripsi',
            'unit' => 'satuan',
            'purchase_price' => 'harga beli',
            'selling_price' => 'harga jual',
            'minimum_stock' => 'stok minimum',
            'current_stock' => 'stok awal',
            'status' => 'status',
            'photo' => 'foto produk',
        ];
    }

    public function messages(): array
    {
        return [
            'current_stock.required' => 'Stok awal wajib diisi.',
            'photo.image' => 'Foto produk harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}

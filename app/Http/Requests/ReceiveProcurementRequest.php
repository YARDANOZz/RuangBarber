<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReceiveProcurementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'received' => ['required', 'array'],
            'received.*' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ];
    }

    public function after(): array
    {
        return [
            function ($validator) {
                $total = collect($this->input('received', []))->sum(fn ($value) => (int) $value);

                if ($total <= 0) {
                    $validator->errors()->add('received', 'Masukkan minimal satu jumlah barang yang diterima.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'received' => 'jumlah diterima',
            'received.*' => 'jumlah diterima',
        ];
    }

    public function messages(): array
    {
        return [
            'received.*.integer' => 'Jumlah diterima harus berupa angka bulat.',
            'received.*.min' => 'Jumlah diterima tidak boleh negatif.',
        ];
    }
}

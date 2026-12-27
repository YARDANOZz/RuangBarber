<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $staff = $this->route('staff');
        $user = $staff?->user;
        $wantsAccount = $this->boolean('create_account');

        $usernameRules = ['nullable', 'string', 'max:50', 'alpha_dash'];

        if ($wantsAccount || $user) {
            $usernameRules = [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user?->id_user, 'id_user'),
            ];
        }

        $passwordRules = $wantsAccount && ! $user
            ? ['required', 'string', 'min:6', 'max:255']
            : ['nullable', 'string', 'min:6', 'max:255'];

        return [
            'staff_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:80'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'create_account' => ['nullable', 'boolean'],
            'username' => $usernameRules,
            'password' => $passwordRules,
        ];
    }

    public function attributes(): array
    {
        return [
            'staff_name' => 'nama staf',
            'phone' => 'nomor telepon',
            'address' => 'alamat',
            'position' => 'jabatan',
            'status' => 'status',
            'username' => 'username',
            'password' => 'password',
        ];
    }

    public function messages(): array
    {
        return [
            'username.unique' => 'Username sudah digunakan akun lain.',
            'username.required' => 'Username wajib diisi untuk membuat akun login.',
            'password.required' => 'Password wajib diisi untuk membuat akun login.',
            'password.min' => 'Password minimal 6 karakter.',
        ];
    }
}

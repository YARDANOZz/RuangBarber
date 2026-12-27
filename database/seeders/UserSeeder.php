<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('role_name', 'admin')->firstOrFail();
        $kapsterRole = Role::where('role_name', 'kapster')->firstOrFail();
        $fajar = Staff::where('staff_name', 'Fajar Nugroho')->first();

        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'id_role' => $adminRole->id_role,
                'id_staff' => null,
                'full_name' => 'Dwi Maulana',
                'password_hash' => 'admin123',
            ]
        );

        User::updateOrCreate(
            ['username' => 'kapster'],
            [
                'id_role' => $kapsterRole->id_role,
                'id_staff' => $fajar?->id_staff,
                'full_name' => 'Fajar Nugroho',
                'password_hash' => 'kapster123',
            ]
        );
    }
}

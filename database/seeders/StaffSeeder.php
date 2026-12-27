<?php

namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['staff_name' => 'Fajar Nugroho', 'phone' => '0812-3400-1001', 'address' => 'Lhokseumawe, Aceh', 'position' => 'Kapster Senior', 'status' => 'active'],
            ['staff_name' => 'Budi Santoso', 'phone' => '0812-3400-1002', 'address' => 'Lhokseumawe, Aceh', 'position' => 'Kapster', 'status' => 'active'],
            ['staff_name' => 'Andi Pratama', 'phone' => '0812-3400-1003', 'address' => 'Lhokseumawe, Aceh', 'position' => 'Kapster', 'status' => 'active'],
            ['staff_name' => 'Rizky Ramadhan', 'phone' => '0812-3400-1004', 'address' => 'Lhokseumawe, Aceh', 'position' => 'Kapster', 'status' => 'active'],
            ['staff_name' => 'Dimas Saputra', 'phone' => '0812-3400-1005', 'address' => 'Lhokseumawe, Aceh', 'position' => 'Kapster', 'status' => 'active'],
            ['staff_name' => 'Hendra Wijaya', 'phone' => '0812-3400-1006', 'address' => 'Lhokseumawe, Aceh', 'position' => 'Kapster', 'status' => 'active'],
        ];

        foreach ($staff as $row) {
            Staff::updateOrCreate(['staff_name' => $row['staff_name']], $row);
        }
    }
}

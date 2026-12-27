<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'supplier_name' => 'Urban Grooming Supply',
                'phone' => '0812-3456-7001',
                'email' => 'order@urbangrooming.example',
                'address' => 'Jl. Sudirman No. 21, Medan',
            ],
            [
                'supplier_name' => 'CleanCare Distributor',
                'phone' => '0812-3456-7002',
                'email' => 'sales@cleancare.example',
                'address' => 'Jl. Diponegoro No. 45, Medan',
            ],
            [
                'supplier_name' => 'Botanical Hair Lab',
                'phone' => '0812-3456-7003',
                'email' => 'hello@botanicalhair.example',
                'address' => 'Jl. Pemuda No. 10, Banda Aceh',
            ],
        ];

        foreach ($suppliers as $row) {
            Supplier::updateOrCreate(['supplier_name' => $row['supplier_name']], $row);
        }
    }
}

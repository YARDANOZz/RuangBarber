<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Staff;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function index(): View
    {
        $summary = [
            'operational_items' => Product::operational()->count(),
            'operational_low' => Product::operational()->lowStock()->count(),
            'grooming_products' => Product::grooming()->count(),
            'grooming_low' => Product::grooming()->lowStock()->count(),
            'suppliers' => Supplier::count(),
            'staff' => Staff::count(),
            'staff_active' => Staff::where('status', 'active')->count(),
            'kapster_accounts' => User::whereNotNull('id_staff')->count(),
        ];

        return view('master-data.index', compact('summary'));
    }
}

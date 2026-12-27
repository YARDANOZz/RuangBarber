<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $products = Product::grooming()
            ->active()
            ->whereNotNull('selling_price')
            ->orderBy('id_product')
            ->get();

        return view('landing', [
            'products' => $products,
            'rb' => config('ruangbarber'),
        ]);
    }
}

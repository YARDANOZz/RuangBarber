<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $operational = [
            ['product_name' => 'Disposable Neck Paper Rolls', 'category' => 'Perlengkapan', 'unit' => 'Roll', 'purchase_price' => 45000, 'current_stock' => 3, 'minimum_stock' => 10, 'description' => 'Kertas leher sekali pakai untuk menjaga kebersihan saat potong rambut.'],
            ['product_name' => 'Sanitizer Spray', 'category' => 'Kebersihan', 'unit' => 'Botol', 'purchase_price' => 38000, 'current_stock' => 14, 'minimum_stock' => 6, 'description' => 'Cairan antiseptik untuk sterilisasi cepat kursi dan peralatan barber.'],
            ['product_name' => 'Neck Strip', 'category' => 'Perlengkapan', 'unit' => 'Pack', 'purchase_price' => 25000, 'current_stock' => 18, 'minimum_stock' => 8, 'description' => 'Neck strip sekali pakai untuk melindungi leher pelanggan.'],
            ['product_name' => 'Cleaning Supplies', 'category' => 'Kebersihan', 'unit' => 'Set', 'purchase_price' => 60000, 'current_stock' => 7, 'minimum_stock' => 5, 'description' => 'Paket perlengkapan pembersih area kerja dan barber station.'],
            ['product_name' => 'Single-Edge Razor Blades (Box 100)', 'category' => 'Alat Cukur', 'unit' => 'Box', 'purchase_price' => 35000, 'current_stock' => 12, 'minimum_stock' => 5, 'description' => 'Mata pisau cukur sekali pakai untuk line up dan perawatan jenggot.'],
            ['product_name' => 'Clipper Disinfectant Spray 500ml', 'category' => 'Kebersihan', 'unit' => 'Botol', 'purchase_price' => 55000, 'current_stock' => 9, 'minimum_stock' => 4, 'description' => 'Semprotan disinfektan khusus mesin clipper dan alat potong.'],
            ['product_name' => 'Hair Clipper Oil 120ml', 'category' => 'Alat Cukur', 'unit' => 'Botol', 'purchase_price' => 40000, 'current_stock' => 8, 'minimum_stock' => 4, 'description' => 'Pelumas mesin clipper agar tetap halus dan awet.'],
            ['product_name' => 'Barber Cape', 'category' => 'Perlengkapan', 'unit' => 'Pcs', 'purchase_price' => 75000, 'current_stock' => 6, 'minimum_stock' => 2, 'description' => 'Cape penutup tubuh pelanggan yang nyaman dan mudah dibersihkan.'],
        ];

        foreach ($operational as $row) {
            Product::updateOrCreate(
                ['product_name' => $row['product_name'], 'product_type' => Product::TYPE_OPERASIONAL],
                array_merge($row, [
                    'product_type' => Product::TYPE_OPERASIONAL,
                    'selling_price' => null,
                    'photo' => null,
                    'status' => 'active',
                ])
            );
        }

        $grooming = [
            ['product_name' => 'Matte Clay Pomade', 'category' => 'Hair Styling', 'unit' => 'Jar', 'purchase_price' => 55000, 'selling_price' => 95000, 'current_stock' => 5, 'minimum_stock' => 10, 'photo' => 'images/products/product-pomade.jpg', 'description' => 'Pomade clay bertekstur matte dengan daya tahan kuat sepanjang hari tanpa membuat rambut terlihat lembap.'],
            ['product_name' => 'Nourishing Hair Vitamin', 'category' => 'Hair Care', 'unit' => 'Botol', 'purchase_price' => 42000, 'selling_price' => 75000, 'current_stock' => 4, 'minimum_stock' => 12, 'photo' => 'images/products/product-vitamin.jpg', 'description' => 'Vitamin rambut dengan formula ringan untuk menutrisi akar dan menjaga rambut tetap sehat bervolume.'],
            ['product_name' => 'Hair Wax', 'category' => 'Hair Styling', 'unit' => 'Jar', 'purchase_price' => 48000, 'selling_price' => 85000, 'current_stock' => 14, 'minimum_stock' => 8, 'photo' => 'images/products/product-wax.jpg', 'description' => 'Hair wax fleksibel untuk styling natural dengan hasil akhir semi-matte yang mudah dibentuk ulang.'],
            ['product_name' => 'Hair Serum', 'category' => 'Hair Care', 'unit' => 'Botol', 'purchase_price' => 50000, 'selling_price' => 90000, 'current_stock' => 11, 'minimum_stock' => 6, 'photo' => 'images/products/product-serum.jpg', 'description' => 'Serum perawatan kulit kepala untuk mengurangi ketombe dan menjaga kelembapan alami rambut.'],
            ['product_name' => 'Hair Styling Powder', 'category' => 'Hair Styling', 'unit' => 'Botol', 'purchase_price' => 40000, 'selling_price' => 70000, 'current_stock' => 9, 'minimum_stock' => 4, 'photo' => 'images/products/product-powder.jpg', 'description' => 'Styling powder untuk menambah volume instan dengan tekstur matte alami dan hasil tahan lama.'],
            ['product_name' => 'Cedarwood Beard Oil', 'category' => 'Beard Care', 'unit' => 'Botol', 'purchase_price' => 45000, 'selling_price' => 80000, 'current_stock' => 16, 'minimum_stock' => 6, 'photo' => 'images/products/product-beardoil.jpg', 'description' => 'Minyak jenggot dengan aroma cedarwood untuk melembutkan, menutrisi, dan merapikan jenggot.'],
        ];

        foreach ($grooming as $row) {
            Product::updateOrCreate(
                ['product_name' => $row['product_name'], 'product_type' => Product::TYPE_GROOMING],
                array_merge($row, [
                    'product_type' => Product::TYPE_GROOMING,
                    'status' => 'active',
                ])
            );
        }
    }
}

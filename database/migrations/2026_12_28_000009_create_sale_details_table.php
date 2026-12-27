<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sale_details', function (Blueprint $table) {
            $table->increments('id_sale_detail');
            $table->unsignedInteger('id_sale');
            $table->unsignedInteger('id_product');
            $table->unsignedInteger('quantity');
            $table->decimal('selling_price', 12, 2);
            $table->decimal('subtotal', 12, 2);

            $table->foreign('id_sale')->references('id_sale')->on('sales')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_product')->references('id_product')->on('products')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};

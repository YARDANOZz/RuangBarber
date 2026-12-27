<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurement_details', function (Blueprint $table) {
            $table->increments('id_procurement_detail');
            $table->unsignedInteger('id_procurement');
            $table->unsignedInteger('id_product');
            $table->unsignedInteger('ordered_quantity');
            $table->unsignedInteger('received_quantity')->default(0);
            $table->decimal('purchase_price', 12, 2)->default(0);

            $table->foreign('id_procurement')->references('id_procurement')->on('procurements')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('id_product')->references('id_product')->on('products')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurement_details');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->increments('id_movement');
            $table->unsignedInteger('id_product');
            $table->unsignedInteger('id_user');
            $table->enum('movement_type', ['masuk', 'keluar', 'penjualan']);
            $table->unsignedInteger('quantity');
            $table->string('reference_type', 30);
            $table->unsignedInteger('reference_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('id_product')->references('id_product')->on('products')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_user')->references('id_user')->on('users')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->index(['movement_type', 'created_at']);
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};

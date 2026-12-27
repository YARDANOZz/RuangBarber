<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurements', function (Blueprint $table) {
            $table->increments('id_procurement');
            $table->unsignedInteger('id_supplier');
            $table->unsignedInteger('id_user');
            $table->date('procurement_date');
            $table->string('status', 30)->default('menunggu_penerimaan');
            $table->dateTime('received_at')->nullable();
            $table->timestamps();

            $table->foreign('id_supplier')->references('id_supplier')->on('suppliers')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_user')->references('id_user')->on('users')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->index(['status', 'procurement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurements');
    }
};

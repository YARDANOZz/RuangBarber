<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->unsignedInteger('id_role');
            $table->unsignedInteger('id_staff')->nullable()->unique();
            $table->string('username', 50)->unique();
            $table->string('password_hash', 255);
            $table->string('full_name', 100);
            $table->rememberToken();
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->foreign('id_role')->references('id_role')->on('roles')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->foreign('id_staff')->references('id_staff')->on('staff')
                ->nullOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

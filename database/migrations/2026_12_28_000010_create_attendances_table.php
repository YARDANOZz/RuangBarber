<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->increments('id_attendance');
            $table->unsignedInteger('id_staff');
            $table->date('attendance_date');
            $table->dateTime('check_in');
            $table->dateTime('check_out')->nullable();
            $table->string('status', 20)->default('hadir');
            $table->timestamps();

            $table->unique(['id_staff', 'attendance_date']);
            $table->foreign('id_staff')->references('id_staff')->on('staff')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->index('attendance_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('patients')->restrictOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->restrictOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->restrictOnDelete();
            $table->date('tanggal');
            $table->unsignedSmallInteger('no_antrian');
            $table->text('keluhan')->nullable();
            $table->enum('status', ['menunggu', 'diperiksa', 'selesai', 'batal'])->default('menunggu');
            $table->timestamps();

            $table->unique(['doctor_id', 'tanggal', 'no_antrian']);
            $table->index(['tanggal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id')->constrained('cabang')->restrictOnDelete();
            $table->string('nomor_meja', 15);
            $table->enum('area', ['indoor', 'outdoor']);
            $table->string('kode_qr', 100)->unique();
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique(['cabang_id', 'nomor_meja'], 'uq_meja_cabang_nomor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};
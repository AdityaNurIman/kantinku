<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ambil', 4);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('siswa_nama');
            $table->string('siswa_kelas');
            $table->unsignedInteger('total');
            $table->enum('status', ['diproses', 'siap', 'selesai', 'dibatalkan'])->default('diproses');
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nama');
            $table->unsignedInteger('harga');
            $table->unsignedInteger('qty');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};

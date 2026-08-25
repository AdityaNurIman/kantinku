<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->unsignedInteger('stok')->nullable()->after('emoji');
            $table->string('foto')->nullable()->after('stok');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('jadwal_ambil', 5)->nullable()->after('status');
            $table->string('metode_bayar', 10)->default('qris')->after('jadwal_ambil');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['jadwal_ambil', 'metode_bayar']);
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn(['stok', 'foto']);
        });
    }
};

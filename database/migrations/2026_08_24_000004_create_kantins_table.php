<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kantins', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('kantin_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->foreignId('kantin_id')->nullable()->constrained()->cascadeOnDelete();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('kantin_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kantin_id');
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kantin_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kantin_id');
        });

        Schema::dropIfExists('kantins');
    }
};

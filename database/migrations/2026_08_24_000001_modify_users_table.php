<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_email_unique');
            $table->dropColumn(['name', 'email', 'email_verified_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('nama');
            $table->string('username')->unique();
            $table->enum('role', ['siswa', 'penjual', 'admin'])->default('siswa');
            $table->string('kelas')->default('-');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama', 'username', 'role', 'kelas']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
        });
    }
};

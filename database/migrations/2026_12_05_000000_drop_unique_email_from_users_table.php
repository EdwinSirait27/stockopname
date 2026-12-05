<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Semua user yang dibuat lewat register memakai email yang sama
 * (it@mjm-bali.co.id), jadi email tidak boleh unik lagi.
 * Login tetap memakai username.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_email_unique');
        });
    }

    public function down(): void
    {
        // Gagal bila sudah ada email dobel; rapikan datanya dulu sebelum rollback.
        Schema::table('users', function (Blueprint $table) {
            $table->unique('email');
        });
    }
};

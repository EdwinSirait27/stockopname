<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sanctum 3.3 menulis kolom expires_at saat createToken(); migration lama
 * (Sanctum 2) belum punya kolom ini sehingga login API gagal.
 * Aman dijalankan di DB yang sudah punya kolomnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('personal_access_tokens', 'expires_at')) {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->timestamp('expires_at')->nullable()->after('last_used_at');
            });
        }
    }

    public function down(): void
    {
        // Sengaja tidak menghapus kolom: Sanctum versi sekarang membutuhkannya.
    }
};

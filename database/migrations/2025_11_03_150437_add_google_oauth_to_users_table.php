<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Kita gunakan Schema::table() untuk memodifikasi
        Schema::table('users', function (Blueprint $table) {
            
            // Tambahkan 3 kolom ini setelah kolom 'remember_token'
            // Kita pakai ->text() untuk jaga-jaga jika tokennya sangat panjang
            
            $table->text('google_access_token')->nullable()->after('remember_token');
            $table->text('google_refresh_token')->nullable()->after('google_access_token');
            $table->timestamp('google_token_expires_at')->nullable()->after('google_refresh_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Fungsi down() ini untuk membatalkan (rollback)
        // Kita hapus kolom yang tadi ditambahkan
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'google_access_token',
                'google_refresh_token',
                'google_token_expires_at'
            ]);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->foreignId('diproses_oleh')->nullable()->after('alasan_pindah')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable()->after('diproses_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropForeign(['diproses_oleh']);
            $table->dropColumn(['diproses_oleh', 'diproses_pada']);
        });
    }
};
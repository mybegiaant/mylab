<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 255)->nullable()->change();
            $table->string('role', 30)->default('mahasiswa')->change();
            $table->string('angkatan', 10)->nullable()->after('kelas_id');
            $table->boolean('aktif')->default(true)->after('angkatan');
        });

        DB::table('users')->where('role', 'admin')->update(['role' => 'kepala_lab']);
        DB::table('users')->where('role', 'user')->update(['role' => 'mahasiswa']);

        Schema::table('labs', function (Blueprint $table) {
            $table->string('lokasi', 150)->nullable()->after('nama_lab');
            $table->unsignedInteger('kapasitas')->nullable()->after('lokasi');
            $table->string('status', 30)->default('aktif')->after('kapasitas');
        });

        Schema::table('jadwal', function (Blueprint $table) {
            $table->string('angkatan', 10)->nullable()->after('kelas_id');
            $table->string('dosen', 150)->nullable()->after('mata_kuliah');
            $table->string('jenis', 30)->default('Kuliah')->after('dosen');
        });

        Schema::table('transaksi', function (Blueprint $table) {
            $table->date('tanggal_pinjam')->change();
            $table->time('jam_mulai')->nullable()->after('tanggal_pinjam');
            $table->string('status', 30)->default('Menunggu')->change();
            $table->text('alasan_penolakan')->nullable()->after('status');
            $table->dropColumn('alasan_pindah');
        });

        DB::table('transaksi')->where('status', 'Menunggu Persetujuan')->update(['status' => 'Menunggu']);
        DB::table('transaksi')->whereNull('jam_mulai')->update(['jam_mulai' => '08:00']);

        Schema::create('pindah_jadwal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('jadwal_asal_id')->constrained('jadwal')->cascadeOnDelete();
            $table->foreignId('lab_tujuan_id')->constrained('labs');
            $table->string('hari_tujuan', 20);
            $table->time('jam_mulai_tujuan');
            $table->time('jam_selesai_tujuan');
            $table->text('alasan');
            $table->string('status', 30)->default('Menunggu');
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diproses_pada')->nullable();
            $table->foreignId('selesai_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pindah_jadwal');

        Schema::table('transaksi', function (Blueprint $table) {
            $table->text('alasan_pindah')->nullable()->after('status');
            $table->dropColumn(['alasan_penolakan', 'jam_mulai']);
            $table->dateTime('tanggal_pinjam')->change();
            $table->enum('status', ['Menunggu Persetujuan', 'Disetujui', 'Ditolak', 'Selesai'])
                ->default('Menunggu Persetujuan')->change();
        });

        DB::table('transaksi')->where('status', 'Menunggu')->update(['status' => 'Menunggu Persetujuan']);

        Schema::table('jadwal', function (Blueprint $table) {
            $table->dropColumn(['angkatan', 'dosen', 'jenis']);
        });

        Schema::table('labs', function (Blueprint $table) {
            $table->dropColumn(['lokasi', 'kapasitas', 'status']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['angkatan', 'aktif']);
            $table->string('name')->nullable(false)->change();
            $table->enum('role', ['admin', 'user'])->default('user')->change();
        });

        DB::table('users')->where('role', 'kepala_lab')->update(['role' => 'admin']);
        DB::table('users')->whereIn('role', ['asisten_lab', 'mahasiswa', 'dosen'])->update(['role' => 'user']);
    }
};

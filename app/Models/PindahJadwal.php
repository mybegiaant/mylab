<?php

namespace App\Models;

use App\Support\JadwalWaktu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PindahJadwal extends Model
{
    use HasFactory;

    public const STATUS = ['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'];

    public const ALUR = [
        'Menunggu' => ['Disetujui', 'Ditolak'],
        'Disetujui' => ['Selesai'],
    ];

    protected $table = 'pindah_jadwal';

    protected $fillable = [
        'user_id', 'jadwal_asal_id', 'lab_tujuan_id', 'hari_tujuan',
        'jam_mulai_tujuan', 'jam_selesai_tujuan', 'alasan', 'status',
        'alasan_penolakan', 'diproses_oleh', 'diproses_pada',
        'selesai_oleh', 'selesai_pada',
    ];

    protected function jamMulaiTujuanLabel(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->jam_mulai_tujuan, 0, 5));
    }

    protected function jamSelesaiTujuanLabel(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->jam_selesai_tujuan, 0, 5));
    }

    protected function jamTujuanLabel(): Attribute
    {
        return Attribute::get(fn () => JadwalWaktu::rentang($this->jam_mulai_tujuan_label, $this->jam_selesai_tujuan_label));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jadwalAsal(): BelongsTo
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_asal_id');
    }

    public function labTujuan(): BelongsTo
    {
        return $this->belongsTo(Lab::class, 'lab_tujuan_id');
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function penyelesai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'selesai_oleh');
    }

    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status', 'Menunggu');
    }

    public static function bentrok(int $labId, string $hari, string $jamMulai, string $jamSelesai, ?int $abaikanId = null): array
    {
        $bentrok = Jadwal::bentrok($labId, $hari, $jamMulai, $jamSelesai);

        static::with(['user', 'labTujuan'])
            ->where('lab_tujuan_id', $labId)
            ->where('hari_tujuan', $hari)
            ->whereIn('status', ['Disetujui', 'Selesai'])
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->get()
            ->each(function ($p) use (&$bentrok, $jamMulai, $jamSelesai) {
                if (JadwalWaktu::beririsan($jamMulai, $jamSelesai, $p->jam_mulai_tujuan_label, $p->jam_selesai_tujuan_label)) {
                    $bentrok[] = [
                        'jenis' => 'Pindah jadwal disetujui',
                        'keterangan' => "{$p->user->name} ({$p->hari_tujuan}, {$p->jam_tujuan_label})",
                    ];
                }
            });

        Transaksi::with('user')
            ->where('lab_id', $labId)
            ->whereIn('status', ['Disetujui', 'Selesai'])
            ->get()
            ->filter(fn ($t) => JadwalWaktu::hariDariTanggal($t->tanggal_pinjam) === $hari
                && JadwalWaktu::beririsan($jamMulai, $jamSelesai, $t->jam_mulai_label, $t->jam_selesai))
            ->each(function ($t) use (&$bentrok) {
                $bentrok[] = [
                    'jenis' => 'Peminjaman disetujui',
                    'keterangan' => "{$t->user->name} ({$t->tanggal_pinjam->format('d/m/Y')}, {$t->jam_label})",
                ];
            });

        return $bentrok;
    }

    public static function adaBentrok(int $labId, string $hari, string $jamMulai, string $jamSelesai, ?int $abaikanId = null): bool
    {
        return static::bentrok($labId, $hari, $jamMulai, $jamSelesai, $abaikanId) !== [];
    }
}

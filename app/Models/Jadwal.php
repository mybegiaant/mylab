<?php

namespace App\Models;

use App\Support\JadwalWaktu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jadwal extends Model
{
    use HasFactory;

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    public const JENIS = ['Kuliah', 'Praktikum'];

    protected $table = 'jadwal';

    protected $fillable = [
        'activity_id', 'kelas_id', 'angkatan', 'lab_id', 'hari', 'jam_mulai', 'jam_selesai',
        'mata_kuliah', 'dosen', 'jenis',
    ];

    protected function jamLabel(): Attribute
    {
        return Attribute::get(fn () => JadwalWaktu::rentang($this->jam_mulai, $this->jam_selesai));
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    public function pindahJadwals(): HasMany
    {
        return $this->hasMany(PindahJadwal::class, 'jadwal_asal_id');
    }

    public function scopeCari(Builder $query, ?string $kw): Builder
    {
        return $query->when($kw, fn ($q) => $q->where(fn ($w) => $w
            ->where('mata_kuliah', 'like', "%{$kw}%")
            ->orWhere('dosen', 'like', "%{$kw}%")
            ->orWhere('angkatan', 'like', "%{$kw}%")
            ->orWhereHas('kelas', fn ($k) => $k->where('nama', 'like', "%{$kw}%"))
            ->orWhereHas('lab', fn ($l) => $l->where('nama_lab', 'like', "%{$kw}%"))));
    }

    public function scopeRuanganResmi(Builder $query): Builder
    {
        return $query->whereHas('lab', fn (Builder $l) => $l->ruanganResmi());
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        $prodiMap = [
            'PTI' => 'Pendidikan Teknologi Informasi',
            'SI' => 'Sistem Informasi',
        ];
        $jenisMap = [
            'teori' => 'Kuliah',
            'praktik' => 'Praktikum',
        ];
        $prodi = $prodiMap[strtoupper((string) ($f['prodi'] ?? ''))] ?? ($f['prodi'] ?? null);
        $jenis = $jenisMap[strtolower((string) ($f['jenis'] ?? ''))] ?? null;

        return $query
            ->cari($f['q'] ?? null)
            ->when($f['lab_id'] ?? null, fn ($q, $v) => $q->where('lab_id', $v))
            ->when($f['hari'] ?? null, fn ($q, $v) => $q->where('hari', $v))
            ->when($f['kelas_id'] ?? null, fn ($q, $v) => $q->where('kelas_id', $v))
            ->when($prodi, fn ($q, $v) => $q->whereHas('kelas', fn (Builder $k) => $k->where('prodi', $v)))
            ->when($jenis, fn ($q, $v) => $q->where('jenis', $v));
    }

    public function scopeUrutHari(Builder $query): Builder
    {
        return $query->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('jam_mulai');
    }

    public static function bentrok(string $labId, string $hari, string $jamMulai, string $jamSelesai, ?int $abaikanId = null): array
    {
        return static::with(['kelas', 'lab'])
            ->where('lab_id', $labId)
            ->where('hari', $hari)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->get()
            ->filter(fn ($j) => JadwalWaktu::beririsan($jamMulai, $jamSelesai, $j->jam_mulai, $j->jam_selesai))
            ->map(fn ($j) => [
                'jenis' => 'Jadwal kuliah',
                'keterangan' => "{$j->mata_kuliah} ({$j->kelas->nama} angkatan {$j->angkatan}, {$j->jam_label})",
            ])
            ->values()
            ->all();
    }
}

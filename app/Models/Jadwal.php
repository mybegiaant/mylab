<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model
{
    use HasFactory;
    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    protected $table = 'jadwal';

    protected $fillable = [
        'kelas_id', 'lab_id', 'hari', 'jam_mulai', 'jam_selesai', 'mata_kuliah',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    public function scopeCari(Builder $query, ?string $kw): Builder
    {
        return $query->when($kw, fn ($q) => $q->where(fn ($w) => $w
            ->where('mata_kuliah', 'like', "%{$kw}%")
            ->orWhereHas('kelas', fn ($k) => $k->where('nama', 'like', "%{$kw}%"))
            ->orWhereHas('lab', fn ($l) => $l->where('nama_lab', 'like', "%{$kw}%"))));
    }

    public function scopeUrutHari(Builder $query): Builder
    {
        return $query->orderByRaw("CASE hari WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 END")
            ->orderBy('jam_mulai');
    }
}
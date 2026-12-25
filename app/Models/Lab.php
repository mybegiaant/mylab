<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lab extends Model
{
    use HasFactory;

    public const STATUS = [
        'aktif' => 'Aktif',
        'tidak_dapat_dipinjam' => 'Tidak dapat dipinjam',
    ];

    protected $table = 'labs';

    protected $fillable = [
        'nama_lab',
        'lokasi',
        'kapasitas',
        'status',
    ];

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }

    public function scopeCari(Builder $query, ?string $kw): Builder
    {
        return $query->when($kw, fn ($q) => $q->where(fn ($w) => $w
            ->where('nama_lab', 'like', "%{$kw}%")
            ->orWhere('lokasi', 'like', "%{$kw}%")));
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function pindahJadwals(): HasMany
    {
        return $this->hasMany(PindahJadwal::class, 'lab_tujuan_id');
    }
}

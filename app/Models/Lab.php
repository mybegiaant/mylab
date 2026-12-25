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

    public const NOMOR_RUANGAN = [1, 2, 3, 4, 5];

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

    public function scopeRuanganResmi(Builder $query): Builder
    {
        return $query->where(function (Builder $w) {
            foreach (self::NOMOR_RUANGAN as $n) {
                $w->orWhereRaw('LOWER(nama_lab) = ?', ["lab {$n}"])
                    ->orWhereRaw('LOWER(nama_lab) LIKE ?', ["lab {$n} %"]);
            }
        });
    }

    public static function nomorDariNama(?string $nama): ?int
    {
        if (preg_match('/^\s*lab\s*([1-5])\b/i', (string) $nama, $m)) {
            return (int) $m[1];
        }

        return null;
    }

    public function nomorRuangan(): ?int
    {
        return self::nomorDariNama($this->nama_lab);
    }

    public function isRuanganResmi(): bool
    {
        return $this->nomorRuangan() !== null;
    }

    public function labelRuangan(): string
    {
        $nomor = $this->nomorRuangan();

        return $nomor ? "Lab {$nomor}" : (string) $this->nama_lab;
    }

    public static function daftarRuangan(bool $hanyaAktif = false)
    {
        return static::query()
            ->ruanganResmi()
            ->when($hanyaAktif, fn (Builder $q) => $q->aktif())
            ->orderBy('nama_lab')
            ->get()
            ->sortBy(fn (Lab $l) => $l->nomorRuangan() ?? 99)
            ->values();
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

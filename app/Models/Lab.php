<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lab extends Model
{
    use HasFactory;
    protected $table = 'labs';

    protected $fillable = [
        'nama_lab',
    ];

    public function scopeCari(Builder $query, ?string $kw): Builder
    {
        return $query->when($kw, fn ($q) => $q->where('nama_lab', 'like', "%{$kw}%"));
    }

    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}
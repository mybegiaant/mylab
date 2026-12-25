<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const PERAN = [
        'kepala_lab'  => 'Kepala Lab',
        'asisten_lab' => 'Asisten Lab',
        'mahasiswa'   => 'Mahasiswa',
        'dosen'       => 'Dosen',
    ];

    public const ADMIN = ['kepala_lab', 'asisten_lab'];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'kelas_id',
        'angkatan',
        'aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    public function pindahJadwals(): HasMany
    {
        return $this->hasMany(PindahJadwal::class);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, self::ADMIN, true);
    }

    public function isKepalaLab(): bool
    {
        return $this->role === 'kepala_lab';
    }

    public function isAsistenLab(): bool
    {
        return $this->role === 'asisten_lab';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    public function isDosen(): bool
    {
        return $this->role === 'dosen';
    }

    public function isPeminjam(): bool
    {
        return ! $this->isAdmin();
    }

    public function bisaKelolaAdmin(): bool
    {
        return $this->isKepalaLab();
    }

    public function bisaAjukanPindahJadwal(): bool
    {
        return $this->isMahasiswa() && $this->kelas_id && $this->angkatan;
    }

    public function peranLabel(): string
    {
        return self::PERAN[$this->role] ?? $this->role;
    }

    public function identitas(): string
    {
        return trim(($this->name ?? '') . ($this->name && $this->kelas ? ' · ' : '') . ($this->kelas?->nama ?? ''))
            ?: $this->email;
    }

    public function scopeCari(Builder $query, ?string $kw): Builder
    {
        return $query->when($kw, fn ($q) => $q->where(fn ($w) => $w
            ->where('name', 'like', "%{$kw}%")
            ->orWhere('email', 'like', "%{$kw}%")
            ->orWhere('angkatan', 'like', "%{$kw}%")));
    }
}

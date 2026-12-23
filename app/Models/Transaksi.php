<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Transaksi extends Model
{
    use HasFactory;
    public const STATUS = ['Menunggu Persetujuan', 'Disetujui', 'Ditolak'];

    public const ALUR = [
        'Menunggu Persetujuan' => ['Disetujui', 'Ditolak'],
    ];

    protected $table = 'transaksi';

    protected $fillable = [
        'user_id', 'lab_id', 'tanggal_pinjam', 'durasi_menit', 'keperluan', 'status',
        'alasan_pindah', 'diproses_oleh', 'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'datetime',
            'diproses_pada'  => 'datetime',
            'durasi_menit'   => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    protected function durasiLabel(): Attribute
    {
        return Attribute::get(function () {
            $menit = (int) ($this->durasi_menit ?? 0);
            $jam = intdiv($menit, 60);
            $sisa = $menit % 60;

            return match (true) {
                $jam > 0 && $sisa > 0 => "{$jam} jam {$sisa} menit",
                $jam > 0 => "{$jam} jam",
                default => "{$sisa} menit",
            };
        });
    }

    protected function selesaiPinjam(): Attribute
    {
        return Attribute::get(fn () => $this->tanggal_pinjam?->copy()->addMinutes((int) ($this->durasi_menit ?? 0)));
    }

    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where('status', 'Disetujui');
    }

    public static function adaBentrok(int $labId, $mulai, int $durasiMenit, ?int $abaikanId = null): bool
    {
        $mulai = Carbon::parse($mulai);
        $selesai = $mulai->copy()->addMinutes($durasiMenit);

        return static::query()
            ->where('lab_id', $labId)
            ->where('status', 'Disetujui')
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->get(['id', 'tanggal_pinjam', 'durasi_menit'])
            ->contains(function ($t) use ($mulai, $selesai) {
                $tMulai = Carbon::parse($t->tanggal_pinjam);
                $tSelesai = $tMulai->copy()->addMinutes((int) $t->durasi_menit);
                return $mulai->lt($tSelesai) && $selesai->gt($tMulai);
            });
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $kw) {
                $q->where(fn ($w) => $w
                    ->where('keperluan', 'like', "%{$kw}%")
                    ->orWhereHas('lab', fn ($l) => $l->where('nama_lab', 'like', "%{$kw}%"))
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$kw}%")));
            })
            ->when($f['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($f['lab_id'] ?? null, fn ($q, $v) => $q->where('lab_id', $v))
            ->when($f['kelas_id'] ?? null, fn ($q, $v) => $q->whereHas('user', fn ($u) => $u->where('kelas_id', $v)))
            ->when($f['dari'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_pinjam', '>=', $v))
            ->when($f['sampai'] ?? null, fn ($q, $v) => $q->whereDate('tanggal_pinjam', '<=', $v));
    }

    public function scopeUrut(Builder $query, ?string $sort, ?string $arah): Builder
    {
        $arah = $arah === 'asc' ? 'asc' : 'desc';

        return match ($sort) {
            'peminjam' => $query->orderBy(User::select('name')->whereColumn('users.id', 'transaksi.user_id'), $arah),
            'lab'      => $query->orderBy(Lab::select('nama_lab')->whereColumn('labs.id', 'transaksi.lab_id'), $arah),
            'status'   => $query->orderBy('status', $arah),
            default    => $query->orderBy('tanggal_pinjam', $arah),
        };
    }
}
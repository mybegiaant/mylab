<?php

namespace App\Models;

use App\Support\JadwalWaktu;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Transaksi extends Model
{
    use HasFactory;

    public const STATUS = ['Menunggu', 'Disetujui', 'Ditolak', 'Selesai'];

    public const ALUR = [
        'Menunggu' => ['Disetujui', 'Ditolak'],
        'Disetujui' => ['Selesai'],
    ];

    protected $table = 'transaksi';

    protected $fillable = [
        'user_id', 'lab_id', 'tanggal_pinjam', 'jam_mulai', 'durasi_menit',
        'keperluan', 'status', 'alasan_penolakan', 'diproses_oleh', 'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam' => 'date',
            'diproses_pada' => 'datetime',
            'durasi_menit' => 'integer',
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

    protected function jamMulaiLabel(): Attribute
    {
        return Attribute::get(fn () => substr((string) $this->jam_mulai, 0, 5));
    }

    protected function jamSelesai(): Attribute
    {
        return Attribute::get(fn () => JadwalWaktu::jamSelesai($this->jam_mulai_label, (int) $this->durasi_menit));
    }

    protected function jamLabel(): Attribute
    {
        return Attribute::get(fn () => JadwalWaktu::rentang($this->jam_mulai_label, $this->jam_selesai));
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

    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->whereIn('status', ['Disetujui', 'Selesai']);
    }

    public static function bentrok(int $labId, $tanggal, string $jamMulai, int $durasiMenit, ?int $abaikanId = null): array
    {
        $tanggal = Carbon::parse($tanggal)->toDateString();
        $hari = JadwalWaktu::hariDariTanggal($tanggal);
        $jamSelesai = JadwalWaktu::jamSelesai($jamMulai, $durasiMenit);
        $bentrok = Jadwal::bentrok($labId, $hari, $jamMulai, $jamSelesai);

        static::with('user')
            ->where('lab_id', $labId)
            ->whereDate('tanggal_pinjam', $tanggal)
            ->whereIn('status', ['Disetujui', 'Selesai'])
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->get()
            ->each(function ($t) use (&$bentrok, $jamMulai, $jamSelesai) {
                $mulai = $t->jam_mulai_label;
                $selesai = $t->jam_selesai;
                if (JadwalWaktu::beririsan($jamMulai, $jamSelesai, $mulai, $selesai)) {
                    $bentrok[] = [
                        'jenis' => 'Peminjaman disetujui',
                        'keterangan' => "{$t->user->name} ({$t->tanggal_pinjam->format('d/m/Y')}, {$mulai} - {$selesai})",
                    ];
                }
            });

        PindahJadwal::with('user')
            ->where('lab_tujuan_id', $labId)
            ->where('hari_tujuan', $hari)
            ->whereIn('status', ['Disetujui', 'Selesai'])
            ->get()
            ->each(function ($p) use (&$bentrok, $jamMulai, $jamSelesai) {
                $mulai = substr($p->jam_mulai_tujuan, 0, 5);
                $selesai = substr($p->jam_selesai_tujuan, 0, 5);
                if (JadwalWaktu::beririsan($jamMulai, $jamSelesai, $mulai, $selesai)) {
                    $bentrok[] = [
                        'jenis' => 'Pindah jadwal disetujui',
                        'keterangan' => "{$p->user->name} ({$p->hari_tujuan}, {$mulai} - {$selesai})",
                    ];
                }
            });

        return $bentrok;
    }

    public static function adaBentrok(int $labId, $tanggal, string $jamMulai, int $durasiMenit, ?int $abaikanId = null): bool
    {
        return static::bentrok($labId, $tanggal, $jamMulai, $durasiMenit, $abaikanId) !== [];
    }

    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when($f['q'] ?? null, function ($q, $kw) {
                $q->where(fn ($w) => $w
                    ->where('keperluan', 'like', "%{$kw}%")
                    ->orWhereHas('lab', fn ($l) => $l->where('nama_lab', 'like', "%{$kw}%"))
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$kw}%")
                        ->orWhere('email', 'like', "%{$kw}%")));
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
            default    => $query->orderBy('tanggal_pinjam', $arah)->orderBy('jam_mulai', $arah),
        };
    }
}

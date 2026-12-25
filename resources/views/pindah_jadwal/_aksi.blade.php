@php $pilihan = \App\Models\PindahJadwal::ALUR[$p->status] ?? []; @endphp
@foreach ($pilihan as $status)
    @if ($status === 'Disetujui')
        <form action="{{ route('pindah-jadwal.status', $p) }}" method="POST">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="Disetujui">
            <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
        </form>
    @elseif ($status === 'Ditolak')
        <button type="button" class="btn btn-tolak btn-sm" data-bs-toggle="modal" data-bs-target="#tolak-p-{{ $p->id }}">Tolak</button>
        @include('transaksi._tolak_modal', ['t' => $p, 'rute' => 'pindah-jadwal.status', 'id' => 'tolak-p-' . $p->id])
    @elseif ($status === 'Selesai')
        <form action="{{ route('pindah-jadwal.selesai', $p) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="btn btn-secondary btn-sm">Tandai Selesai</button>
        </form>
    @endif
@endforeach

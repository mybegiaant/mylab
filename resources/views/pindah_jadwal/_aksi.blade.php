@php $pilihan = \App\Models\PindahJadwal::ALUR[$p->status] ?? []; @endphp
@if ($pilihan)
    <div class="d-flex flex-wrap gap-2">
        @foreach ($pilihan as $status)
            @if ($status === 'Disetujui')
                <form action="{{ route('pindah-jadwal.status', $p) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="Disetujui">
                    <button type="submit" class="my-btn my-btn-primary">Setujui</button>
                </form>
            @elseif ($status === 'Ditolak')
                <button type="button" class="my-btn my-btn-danger" data-bs-toggle="modal" data-bs-target="#tolak-p-{{ $p->id }}">Tolak</button>
            @elseif ($status === 'Selesai')
                <form action="{{ route('pindah-jadwal.selesai', $p) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="my-btn my-btn-tonal">Tandai Selesai</button>
                </form>
            @endif
        @endforeach
    </div>
@endif

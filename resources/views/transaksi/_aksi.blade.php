@php
    $pilihan = \App\Models\Transaksi::ALUR[$t->status] ?? [];
@endphp
@if ($pilihan)
    <div class="d-flex flex-wrap gap-1">
        @foreach ($pilihan as $status)
            @if ($status === 'Disetujui')
                <form action="{{ route('transaksi.status', $t) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="Disetujui">
                    <button type="submit" class="btn btn-primary btn-sm">Setujui</button>
                </form>
            @elseif ($status === 'Ditolak')
                <button type="button" class="btn btn-tolak btn-sm" data-bs-toggle="modal" data-bs-target="#tolak-{{ $t->id }}">Tolak</button>
                @include('transaksi._tolak_modal', ['t' => $t, 'id' => 'tolak-' . $t->id])
            @elseif ($status === 'Selesai')
                <form action="{{ route('transaksi.status', $t) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="Selesai">
                    <button type="submit" class="btn btn-secondary btn-sm">Tandai Selesai</button>
                </form>
            @endif
        @endforeach
    </div>
@else
    -
@endif

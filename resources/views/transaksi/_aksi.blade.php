@php
    $tombol = [
        'Disetujui' => ['Setujui', 'primary'],
        'Ditolak'   => ['Tolak', 'outline-dark'],
        'Selesai'   => ['Tandai Selesai', 'secondary'],
    ];
    $pilihan = \App\Models\Transaksi::ALUR[$t->status] ?? [];
@endphp

<div class="d-flex gap-1">
    @forelse ($pilihan as $status)
        <form action="{{ route('transaksi.status', $t) }}" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ $status }}">
            <button type="submit" class="btn btn-{{ $tombol[$status][1] }} btn-sm">{{ $tombol[$status][0] }}</button>
        </form>
    @empty
        -
    @endforelse
</div>
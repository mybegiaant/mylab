@php
    $actionUrl ??= route('jadwal.index');
    $filter ??= [];
    $tampilan ??= 'tabel';
    $jenisKosong ??= false;
    $aktifFilter = collect(['q', 'prodi', 'jenis', 'hari', 'lab_id'])->contains(fn ($k) => ! empty($filter[$k]));
@endphp

<details class="my-sheet-detail my-filter-card my-card" @if ($aktifFilter) open @endif>
    <summary class="my-chip">
        <span class="material-symbols-rounded" aria-hidden="true">filter_list</span> Filter jadwal
        @if ($aktifFilter)
            <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
        @endif
    </summary>
    <div class="my-sheet-body">
        <div class="my-sheet-head">
            <h2 class="my-sheet-title">Filter Jadwal</h2>
            <button type="button" class="my-chip my-chip-sm my-sheet-close" onclick="this.closest('details').removeAttribute('open')">Tutup</button>
        </div>

        <form method="GET" action="{{ $actionUrl }}" class="my-stack" style="gap:12px">
            <input type="hidden" name="tampilan" value="{{ $tampilan }}">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="q" class="my-label">Cari</label>
                    <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="my-input" placeholder="Kelas, mata kuliah, dosen, atau ruang">
                </div>
                <div class="col-6 col-md-2">
                    <label for="prodi" class="my-label">Prodi</label>
                    <select name="prodi" id="prodi" class="my-select">
                        <option value="">Semua</option>
                        <option value="PTI" @selected(($filter['prodi'] ?? '') === 'PTI')>PTI</option>
                        <option value="SI" @selected(($filter['prodi'] ?? '') === 'SI')>SI</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="jenis" class="my-label">Jenis</label>
                    <select name="jenis" id="jenis" class="my-select">
                        <option value="">Semua</option>
                        <option value="Teori" @selected(($filter['jenis'] ?? '') === 'Teori')>Teori</option>
                        <option value="Praktik" @selected(($filter['jenis'] ?? '') === 'Praktik')>Praktik</option>
                        <option value="kosong" @selected(strtolower((string) ($filter['jenis'] ?? '')) === 'kosong')>Jadwal Kosong</option>
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="hari" class="my-label">Hari</label>
                    <select name="hari" id="hari" class="my-select">
                        <option value="">Semua</option>
                        @foreach ($hariList as $h)
                            <option value="{{ $h }}" @selected(($filter['hari'] ?? '') === $h)>
                                {{ $h }}{{ ($hariIni ?? '') === $h ? ' (hari ini)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="lab_id" class="my-label">Ruangan</label>
                    <select name="lab_id" id="lab_id" class="my-select">
                        <option value="">Semua</option>
                        @foreach ($labs as $l)
                            <option value="{{ $l->id }}" @selected(($filter['lab_id'] ?? '') == $l->id)>{{ $l->labelRuangan() }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="my-chip-row">
                    <span class="my-muted small me-1">Tampilan:</span>
                    @foreach (['tabel' => 'Tabel', 'grid' => 'Grid', 'kelas' => 'Kelas'] as $key => $label)
                        <a class="my-chip my-chip-sm {{ $tampilan === $key ? 'active' : '' }}"
                           href="{{ $actionUrl . '?' . http_build_query(array_merge(array_filter($filter, fn ($v) => $v !== null && $v !== ''), ['tampilan' => $key])) }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="my-btn my-btn-primary">Terapkan</button>
                    <a href="{{ $actionUrl }}" class="my-btn my-btn-tonal">Reset</a>
                </div>
            </div>
        </form>

        <div class="my-chip-row mt-3">
            <a class="my-chip my-chip-sm {{ empty($filter['hari']) ? 'active' : '' }}"
               href="{{ $actionUrl . '?' . http_build_query(array_diff_key(array_filter($filter, fn ($v) => $v !== null && $v !== ''), ['hari' => 1])) }}">
                Semua hari
            </a>
            @foreach ($hariList as $h)
                <a class="my-chip my-chip-sm {{ ($filter['hari'] ?? '') === $h ? 'active' : '' }}"
                   href="{{ $actionUrl . '?' . http_build_query(array_merge(array_filter($filter, fn ($v) => $v !== null && $v !== ''), ['hari' => $h])) }}">
                    {{ $h }}{{ ($hariIni ?? '') === $h ? ' · hari ini' : '' }}
                </a>
            @endforeach
        </div>
    </div>
</details>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <p class="my-muted mb-0">Menampilkan <strong>{{ $totalTampil }}</strong> {{ $jenisKosong ? 'slot jadwal kosong' : 'jadwal' }}.</p>
</div>

@if ($jenisKosong)
    @if ($slotKosong->isEmpty())
        <div class="my-kosong">
            <span class="material-symbols-rounded" style="font-size:40px;color:var(--my-primary)" aria-hidden="true">event_busy</span>
            <p class="mb-2">Tidak ada slot jadwal kosong yang cocok.</p>
            <a class="my-link" href="{{ $actionUrl }}">Reset filter <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></a>
        </div>
    @elseif ($tampilan === 'grid')
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            @foreach ($slotKosong as $s)
                <div class="col">
                    <div class="my-card h-100" style="margin-bottom:0">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="my-chip my-chip-sm active">{{ $s['hari'] }}{{ ($hariIni ?? '') === $s['hari'] ? ' (hari ini)' : '' }}</span>
                            <span class="my-chip my-chip-sm">Kosong</span>
                        </div>
                        <div class="fw-semibold fs-5">{{ $s['lab'] }}</div>
                        <div class="my-muted">{{ $s['jam_mulai'] }} - {{ $s['jam_selesai'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr><th class="ps-4">Hari</th><th>Jam</th><th class="pe-4">Ruangan</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($slotKosong as $s)
                            <tr>
                                <td class="ps-4"><strong>{{ $s['hari'] }}</strong>{{ ($hariIni ?? '') === $s['hari'] ? ' (hari ini)' : '' }}</td>
                                <td>{{ $s['jam_mulai'] }} - {{ $s['jam_selesai'] }}</td>
                                <td class="pe-4">{{ $s['lab'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="my-mobile-list">
            @foreach ($slotKosong as $s)
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="my-chip my-chip-sm active">{{ $s['hari'] }}, {{ $s['jam_mulai'] }} - {{ $s['jam_selesai'] }}</span>
                        <span class="my-chip my-chip-sm">Kosong</span>
                    </div>
                    <div class="fw-semibold fs-5">{{ $s['lab'] }}</div>
                </div>
            @endforeach
        </div>
    @endif
@else
    @if ($jadwals->isEmpty())
        <div class="my-kosong">
            <span class="material-symbols-rounded" style="font-size:40px;color:var(--my-primary)" aria-hidden="true">event_note</span>
            <p class="mb-2">Tidak ada jadwal yang cocok.</p>
            <a class="my-link" href="{{ $actionUrl }}">Reset filter <span class="material-symbols-rounded" aria-hidden="true">arrow_forward</span></a>
        </div>
    @elseif ($tampilan === 'grid')
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
            @foreach ($jadwals as $j)
                <div class="col">
                    <div class="my-card h-100" style="margin-bottom:0">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <span class="my-chip my-chip-sm active">{{ $j->hari }}, {{ $j->jam_label }}</span>
                            <span class="my-chip my-chip-sm">{{ $j->jenis }}</span>
                        </div>
                        <div class="fw-semibold fs-5">{{ $j->mata_kuliah }}</div>
                        <div class="my-muted">{{ $j->kelas->nama }} · Angkatan {{ $j->angkatan }}</div>
                        <div class="my-muted">{{ $j->dosen ?? '-' }}</div>
                        <div class="mt-2 d-flex align-items-center gap-2">
                            <span class="material-symbols-rounded" style="color:var(--my-primary)" aria-hidden="true">meeting_room</span>
                            {{ $j->lab->nama_lab }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif ($tampilan === 'kelas')
        @php $perKelas = $jadwals->groupBy(fn ($j) => $j->kelas->nama ?? 'Lainnya'); @endphp
        <div class="my-stack">
            @foreach ($perKelas as $namaKelas => $items)
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3 class="mb-0" style="font-size:18px">{{ $namaKelas }}</h3>
                        <span class="my-chip my-chip-sm">{{ $items->count() }} jadwal</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr><th>Hari &amp; Jam</th><th>Mata Kuliah</th><th>Dosen</th><th>Ruangan</th><th>Jenis</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $j)
                                    <tr>
                                        <td><strong>{{ $j->hari }}</strong> · {{ $j->jam_label }}</td>
                                        <td>{{ $j->mata_kuliah }}</td>
                                        <td>{{ $j->dosen ?? '-' }}</td>
                                        <td>{{ $j->lab->nama_lab }}</td>
                                        <td><span class="my-chip my-chip-sm">{{ $j->jenis }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="my-card my-table-desktop" style="padding:0;overflow:hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Hari &amp; Jam</th>
                            <th>Kelas / Angkatan</th>
                            <th>Mata Kuliah</th>
                            <th>Dosen</th>
                            <th>Lab</th>
                            <th class="pe-4">Jenis</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jadwals as $j)
                            <tr>
                                <td class="ps-4"><strong>{{ $j->hari }}</strong><br><span class="my-muted">{{ $j->jam_label }}</span></td>
                                <td>{{ $j->kelas->nama }}<br><span class="my-muted">Angkatan {{ $j->angkatan }}</span></td>
                                <td>{{ $j->mata_kuliah }}</td>
                                <td>{{ $j->dosen ?? '-' }}</td>
                                <td>{{ $j->lab->nama_lab }}</td>
                                <td class="pe-4"><span class="my-chip my-chip-sm">{{ $j->jenis }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="my-mobile-list">
            @foreach ($jadwals as $j)
                <div class="my-card" style="margin-bottom:0">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <span class="my-chip my-chip-sm active">{{ $j->hari }}, {{ $j->jam_label }}</span>
                        <span class="my-chip my-chip-sm">{{ $j->jenis }}</span>
                    </div>
                    <div class="fw-semibold fs-5">{{ $j->mata_kuliah }}</div>
                    <div class="my-muted">{{ $j->kelas->nama }} · Angkatan {{ $j->angkatan }}</div>
                    <div class="my-muted">{{ $j->dosen ?? '-' }}</div>
                    <div class="mt-2 d-flex align-items-center gap-2">
                        <span class="material-symbols-rounded" style="color:var(--my-primary)" aria-hidden="true">meeting_room</span>
                        {{ $j->lab->nama_lab }}
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if (method_exists($jadwals, 'links'))
        <div>{{ $jadwals->links() }}</div>
    @endif
@endif

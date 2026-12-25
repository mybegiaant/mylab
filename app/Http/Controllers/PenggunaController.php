<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        $penggunas = User::with('kelas')
            ->cari($request->q)
            ->when($request->role, fn ($q, $role) => $q->where('role', $role))
            ->when($request->filled('aktif'), fn ($q) => $q->where('aktif', $request->boolean('aktif')))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', [
            'penggunas'  => $penggunas,
            'peranList'  => User::PERAN,
        ]);
    }

    public function create()
    {
        return view('pengguna.create', [
            'kelas'     => Kelas::orderBy('nama')->get(),
            'peranList' => $this->peranYangBisaDibuat(),
            'angkatan'  => $this->angkatanOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $this->pastikanBolehKelola($validated['role']);

        if ($validated['role'] === 'dosen' && empty($validated['name'])) {
            $validated['name'] = ucfirst(strtok($validated['email'], '@'));
        }

        if ($validated['role'] !== 'mahasiswa') {
            $validated['kelas_id'] = null;
            $validated['angkatan'] = null;
        }

        User::create($validated + ['aktif' => true]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        $this->pastikanBolehKelola($pengguna->role, $pengguna);

        return view('pengguna.edit', [
            'pengguna'  => $pengguna,
            'kelas'     => Kelas::orderBy('nama')->get(),
            'peranList' => $this->peranYangBisaDibuat(),
            'angkatan'  => $this->angkatanOptions(),
        ]);
    }

    public function update(Request $request, User $pengguna)
    {
        $this->pastikanBolehKelola($pengguna->role, $pengguna);

        $validated = $request->validate($this->rules($pengguna->id));
        $this->pastikanBolehKelola($validated['role']);

        if ($pengguna->id === auth()->id() && $validated['role'] !== $pengguna->role) {
            return back()->with('error', 'Anda tidak bisa mengubah peran akun sendiri.');
        }

        if ($validated['role'] === 'dosen' && empty($validated['name'])) {
            $validated['name'] = ucfirst(strtok($validated['email'], '@'));
        }

        if ($validated['role'] !== 'mahasiswa') {
            $validated['kelas_id'] = null;
            $validated['angkatan'] = null;
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $pengguna->update($validated);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function aktif(Request $request, User $pengguna)
    {
        $validated = $request->validate(['aktif' => 'required|boolean']);
        $this->pastikanBolehKelola($pengguna->role, $pengguna);

        if ($pengguna->id === auth()->id() && ! $validated['aktif']) {
            return back()->with('error', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }

        if (! $validated['aktif'] && $pengguna->isKepalaLab() && User::where('role', 'kepala_lab')->where('aktif', true)->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu Kepala Lab yang aktif.');
        }

        $pengguna->update(['aktif' => $validated['aktif']]);

        return back()->with('success', $validated['aktif'] ? 'Akun berhasil diaktifkan.' : 'Akun berhasil dinonaktifkan.');
    }

    private function rules(?int $abaikanId = null): array
    {
        return [
            'name'     => 'nullable|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($abaikanId)],
            'password' => 'nullable|string|min:8',
            'role'     => ['required', Rule::in(array_keys(User::PERAN))],
            'kelas_id' => 'nullable|required_if:role,mahasiswa|exists:kelas,id',
            'angkatan' => 'nullable|required_if:role,mahasiswa|string|max:10',
        ];
    }

    private function peranYangBisaDibuat(): array
    {
        $peran = User::PERAN;

        return auth()->user()->bisaKelolaAdmin()
            ? $peran
            : array_diff_key($peran, array_flip(User::ADMIN));
    }

    private function angkatanOptions(): array
    {
        $tahun = (int) date('Y');

        return range($tahun - 4, $tahun + 1);
    }

    private function pastikanBolehKelola(string $role, ?User $target = null): void
    {
        $adminTerlibat = in_array($role, User::ADMIN, true) || ($target && in_array($target->role, User::ADMIN, true));

        abort_if($adminTerlibat && ! auth()->user()->bisaKelolaAdmin(), 403, 'Hanya Kepala Lab yang dapat mengelola akun admin.');
    }
}

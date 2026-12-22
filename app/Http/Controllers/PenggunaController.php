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
            ->when($request->filled('q'), function ($query) use ($request) {
                $kw = $request->q;
                $query->where(function ($w) use ($kw) {
                    $w->where('name', 'like', "%{$kw}%")
                      ->orWhere('email', 'like', "%{$kw}%");
                });
            })
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', compact('penggunas'));
    }

    public function create()
    {
        return view('pengguna.create', ['kelas' => Kelas::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'role'     => ['required', Rule::in(['admin', 'user'])],
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        User::create($validated);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('pengguna.edit', [
            'pengguna' => $pengguna,
            'kelas'    => Kelas::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, User $pengguna)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
            'password' => 'nullable|string|min:8',
            'role'     => ['required', Rule::in(['admin', 'user'])],
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $pengguna->update($validated);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna)
    {
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        if ($pengguna->transaksis()->exists()) {
            return back()->with('error', 'Pengguna tidak bisa dihapus karena memiliki riwayat peminjaman.');
        }

        $pengguna->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
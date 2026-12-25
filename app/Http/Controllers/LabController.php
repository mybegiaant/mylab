<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LabController extends Controller
{
    public function index(Request $request)
    {
        $labs = Lab::cari($request->q)
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->orderBy('nama_lab')
            ->paginate(10)
            ->withQueryString();

        return view('lab.index', ['labs' => $labs, 'statusList' => Lab::STATUS]);
    }

    public function create()
    {
        return view('lab.create', ['statusList' => Lab::STATUS]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        Lab::create($validated);

        return redirect()->route('lab.index')->with('success', 'Lab berhasil ditambahkan.');
    }

    public function edit(Lab $lab)
    {
        return view('lab.edit', ['lab' => $lab, 'statusList' => Lab::STATUS]);
    }

    public function update(Request $request, Lab $lab)
    {
        $lab->update($request->validate($this->rules($lab->id)));

        return redirect()->route('lab.index')->with('success', 'Lab berhasil diperbarui.');
    }

    public function destroy(Lab $lab)
    {
        if ($lab->transaksis()->exists() || $lab->jadwals()->exists() || $lab->pindahJadwals()->exists()) {
            return redirect()->route('lab.index')
                ->with('error', 'Lab tidak bisa dihapus karena masih memiliki jadwal atau riwayat peminjaman. Nonaktifkan lab sebagai gantinya.');
        }

        $lab->delete();

        return redirect()->route('lab.index')->with('success', 'Lab berhasil dihapus.');
    }

    private function rules(?int $abaikanId = null): array
    {
        return [
            'nama_lab'  => ['required', 'string', 'max:100', Rule::unique('labs', 'nama_lab')->ignore($abaikanId)],
            'lokasi'    => 'nullable|string|max:150',
            'kapasitas' => 'nullable|integer|min:1|max:500',
            'status'    => ['required', Rule::in(array_keys(Lab::STATUS))],
        ];
    }
}

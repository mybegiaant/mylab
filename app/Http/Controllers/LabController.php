<?php

namespace App\Http\Controllers;

use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LabController extends Controller
{
    public function index(Request $request)
    {
        $labs = Lab::query()
            ->when($request->filled('q'), fn ($q) => $q->where('nama_lab', 'like', '%' . $request->q . '%'))
            ->orderBy('nama_lab')
            ->paginate(10)
            ->withQueryString();

        return view('lab.index', compact('labs'));
    }

    public function create()
    {
        return view('lab.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lab' => 'required|string|max:100|unique:labs,nama_lab',
        ]);

        Lab::create($validated);

        return redirect()->route('lab.index')->with('success', 'Lab berhasil ditambahkan.');
    }

    public function edit(Lab $lab)
    {
        return view('lab.edit', compact('lab'));
    }

    public function update(Request $request, Lab $lab)
    {
        $validated = $request->validate([
            'nama_lab' => [
                'required',
                'string',
                'max:100',
                Rule::unique('labs', 'nama_lab')->ignore($lab->id),
            ],
        ]);

        $lab->update($validated);

        return redirect()->route('lab.index')->with('success', 'Lab berhasil diperbarui.');
    }

    public function destroy(Lab $lab)
    {
        if ($lab->transaksis()->exists()) {
            return redirect()->route('lab.index')
                ->with('error', 'Lab tidak bisa dihapus karena masih memiliki riwayat peminjaman.');
        }

        $lab->delete();

        return redirect()->route('lab.index')->with('success', 'Lab berhasil dihapus.');
    }
}
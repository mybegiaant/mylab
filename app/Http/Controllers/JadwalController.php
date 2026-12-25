<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Lab;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    public function index(Request $request)
    {
        $jadwals = Jadwal::with(['kelas', 'lab'])
            ->filter($request->only(['q', 'lab_id', 'hari', 'kelas_id']))
            ->urutHari()
            ->paginate(10)
            ->withQueryString();

        return view('jadwal.index', [
            'jadwals'  => $jadwals,
            'hariList' => Jadwal::HARI,
            'labs'     => Lab::orderBy('nama_lab')->get(),
            'kelas'    => Kelas::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('jadwal.create', $this->dataForm());
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        if ($this->adaBentrok($validated)) {
            return back()->withInput()
                ->withErrors(['jam_mulai' => 'Lab sudah terpakai pada hari dan jam tersebut. Pilih lab atau jam lain.']);
        }

        Jadwal::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('jadwal.edit', $this->dataForm() + ['jadwal' => $jadwal]);
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate($this->rules());

        if ($this->adaBentrok($validated, $jadwal->id)) {
            return back()->withInput()
                ->withErrors(['jam_mulai' => 'Lab sudah terpakai pada hari dan jam tersebut. Pilih lab atau jam lain.']);
        }

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'kelas_id'    => 'required|exists:kelas,id',
            'angkatan'    => 'required|string|max:10',
            'lab_id'      => 'required|exists:labs,id',
            'hari'        => ['required', Rule::in(Jadwal::HARI)],
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'mata_kuliah' => 'required|string|max:150',
            'dosen'       => 'nullable|string|max:150',
            'jenis'       => ['required', Rule::in(Jadwal::JENIS)],
        ];
    }

    private function dataForm(): array
    {
        return [
            'kelas'     => Kelas::orderBy('nama')->get(),
            'labs'      => Lab::orderBy('nama_lab')->get(),
            'hariList'  => Jadwal::HARI,
            'jenisList' => Jadwal::JENIS,
            'angkatan'  => range((int) date('Y') - 4, (int) date('Y') + 1),
        ];
    }

    private function adaBentrok(array $data, ?int $abaikanId = null): bool
    {
        return Jadwal::where('lab_id', $data['lab_id'])
            ->where('hari', $data['hari'])
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->exists();
    }
}

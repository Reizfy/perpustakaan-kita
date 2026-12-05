<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::orderBy('nama')->paginate(10);

        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create', ['anggota' => new Anggota]);
    }

    public function store(Request $request)
    {
        Anggota::create($this->validasi($request));

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota)
    {
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $anggota->update($this->validasi($request, $anggota));

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->peminjaman()->exists()) {
            return back()->with('error', 'Anggota tidak bisa dihapus karena memiliki riwayat peminjaman.');
        }

        $anggota->delete();

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }

    private function validasi(Request $request, ?Anggota $anggota = null): array
    {
        return $request->validate([
            'kode_anggota' => ['required', 'string', 'max:20', Rule::unique('anggota', 'kode_anggota')->ignore($anggota)],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('anggota', 'email')->ignore($anggota)],
            'no_hp' => ['required', 'regex:/^[0-9+]{8,20}$/'],
            'alamat' => ['nullable', 'string', 'max:500'],
        ], [
            'no_hp.regex' => 'No. HP hanya boleh berisi angka (8–20 digit).',
        ]);
    }
}

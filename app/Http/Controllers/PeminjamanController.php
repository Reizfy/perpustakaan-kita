<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['buku', 'anggota'])->latest('tanggal_pinjam')->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        return view('peminjaman.create', $this->dataForm(new Peminjaman(['tanggal_pinjam' => now(), 'status' => 'dipinjam'])));
    }

    public function store(Request $request)
    {
        Peminjaman::create($this->validasi($request));

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        return view('peminjaman.edit', $this->dataForm($peminjaman));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $peminjaman->update($this->validasi($request, $peminjaman));

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

    private function dataForm(Peminjaman $peminjaman): array
    {
        return [
            'peminjaman' => $peminjaman,
            'buku' => Buku::orderBy('judul')->get(),
            'anggota' => Anggota::orderBy('nama')->get(),
        ];
    }

    private function validasi(Request $request, ?Peminjaman $peminjaman = null): array
    {
        $data = $request->validate([
            'buku_id' => ['required', 'exists:buku,id'],
            'anggota_id' => ['required', 'exists:anggota,id'],
            'tanggal_pinjam' => ['required', 'date'],
            'tanggal_kembali' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam', 'required_if:status,dikembalikan'],
            'status' => ['required', 'in:dipinjam,dikembalikan'],
        ], [
            'tanggal_kembali.required_if' => 'Tanggal kembali wajib diisi jika status dikembalikan.',
        ]);

        // Peminjaman aktif tidak boleh melebihi stok buku
        if ($data['status'] === 'dipinjam' && Buku::find($data['buku_id'])->tersedia($peminjaman?->id) < 1) {
            throw ValidationException::withMessages(['buku_id' => 'Stok buku ini sedang habis dipinjam.']);
        }

        return $data;
    }
}

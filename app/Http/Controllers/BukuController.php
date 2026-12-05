<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $buku = Buku::with('kategori')
            ->withCount(['peminjaman as dipinjam_count' => fn ($q) => $q->where('status', 'dipinjam')])
            ->when($request->q, fn ($q, $cari) => $q->where(fn ($q) => $q->where('judul', 'like', "%{$cari}%")->orWhere('penulis', 'like', "%{$cari}%")))
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create', ['buku' => new Buku, 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Buku::create($this->validasi($request));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', ['buku' => $buku, 'kategori' => Kategori::orderBy('nama')->get()]);
    }

    public function update(Request $request, Buku $buku)
    {
        $buku->update($this->validasi($request, $buku));

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->peminjaman()->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena memiliki riwayat peminjaman.');
        }

        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus.');
    }

    private function validasi(Request $request, ?Buku $buku = null): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['nullable', 'string', 'max:255'],
            'tahun_terbit' => ['nullable', 'integer', 'min:1000', 'max:'.date('Y')],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('buku', 'isbn')->ignore($buku)],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
    }
}

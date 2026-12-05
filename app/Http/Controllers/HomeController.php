<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'jumlah' => [
                'Kategori' => Kategori::count(),
                'Buku' => Buku::count(),
                'Anggota' => Anggota::count(),
                'Sedang Dipinjam' => Peminjaman::where('status', 'dipinjam')->count(),
            ],
            'terbaru' => Peminjaman::with(['buku', 'anggota'])->latest()->take(5)->get(),
        ]);
    }
}

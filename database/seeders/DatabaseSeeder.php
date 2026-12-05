<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpustakaan.test',
            'password' => 'password', // di-hash otomatis oleh cast 'hashed' pada model User
        ]);

        $fiksi = Kategori::create(['nama' => 'Fiksi', 'deskripsi' => 'Novel dan cerita pendek']);
        $teknologi = Kategori::create(['nama' => 'Teknologi', 'deskripsi' => 'Pemrograman dan komputer']);
        Kategori::create(['nama' => 'Sejarah', 'deskripsi' => 'Buku sejarah Indonesia dan dunia']);

        $buku1 = Buku::create(['kategori_id' => $fiksi->id, 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2005, 'isbn' => '9789793062792', 'stok' => 3]);
        $buku2 = Buku::create(['kategori_id' => $fiksi->id, 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun_terbit' => 1980, 'stok' => 2]);
        Buku::create(['kategori_id' => $teknologi->id, 'judul' => 'Belajar Laravel untuk Pemula', 'penulis' => 'Tim Penulis', 'penerbit' => 'Informatika', 'tahun_terbit' => 2024, 'stok' => 5]);

        $a1 = Anggota::create(['kode_anggota' => 'AGT001', 'nama' => 'Budi Santoso', 'email' => 'budi@example.com', 'no_hp' => '081234567890', 'alamat' => 'Jl. Merdeka No. 1']);
        $a2 = Anggota::create(['kode_anggota' => 'AGT002', 'nama' => 'Siti Aminah', 'email' => 'siti@example.com', 'no_hp' => '081298765432']);

        Peminjaman::create(['buku_id' => $buku1->id, 'anggota_id' => $a1->id, 'tanggal_pinjam' => now()->subDays(3), 'status' => 'dipinjam']);
        Peminjaman::create(['buku_id' => $buku2->id, 'anggota_id' => $a2->id, 'tanggal_pinjam' => now()->subDays(10), 'tanggal_kembali' => now()->subDays(2), 'status' => 'dikembalikan']);
    }
}

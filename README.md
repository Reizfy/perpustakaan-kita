# Perpustakaan Kita

Aplikasi web sederhana untuk mengelola perpustakaan: data kategori, buku, anggota, dan transaksi peminjaman. Dibuat untuk Tugas Pengganti UTS mata kuliah Pemrograman Web.

## Deskripsi

Pencatatan buku dan peminjaman yang masih manual (buku tulis/spreadsheet) membuat petugas sulit mengetahui buku mana yang sedang dipinjam, oleh siapa, dan berapa eksemplar yang masih tersedia. Aplikasi ini menyimpan semua data tersebut di database dan otomatis menghitung stok tersedia dari peminjaman yang masih aktif.

## Fitur Utama

- **Login / Register / Logout** (Laravel UI, Bootstrap). Semua halaman data hanya bisa diakses setelah login.
- **Dashboard** ringkasan jumlah data dan peminjaman terbaru.
- **CRUD Kategori**: kategori tidak bisa dihapus selama masih memiliki buku.
- **CRUD Buku**: pencarian judul/penulis, kolom stok dan jumlah *tersedia*.
- **CRUD Anggota**: kode anggota & email unik, validasi format no. HP.
- **CRUD Peminjaman**: menolak peminjaman jika stok buku sudah habis dipinjam; tanggal kembali wajib diisi saat status *dikembalikan*.
- Validasi form di setiap input, proteksi CSRF di setiap form, pagination Bootstrap.

## Struktur Database

| Tabel | Kolom penting | Relasi |
|---|---|---|
| `users` | name, email, password | – (untuk login) |
| `kategori` | nama (unik), deskripsi | 1 kategori → banyak buku |
| `buku` | kategori_id, judul, penulis, penerbit, tahun_terbit, isbn (unik), stok | milik 1 kategori; 1 buku → banyak peminjaman |
| `anggota` | kode_anggota (unik), nama, email (unik), no_hp, alamat | 1 anggota → banyak peminjaman |
| `peminjaman` | buku_id, anggota_id, tanggal_pinjam, tanggal_kembali, status | milik 1 buku dan 1 anggota |

```mermaid
erDiagram
    KATEGORI ||--o{ BUKU : memiliki
    BUKU ||--o{ PEMINJAMAN : dipinjam
    ANGGOTA ||--o{ PEMINJAMAN : melakukan
```

## Teknologi

- PHP 8.2+, Laravel 12
- Laravel UI (authentication scaffolding) + Bootstrap 5
- Vite (build asset)
- SQLite (default, bisa diganti MySQL lewat `.env`)
- PHPUnit (feature test)

## Cara Menjalankan

Prasyarat: PHP ≥ 8.2 (ekstensi `pdo_sqlite` aktif), Composer, Node.js ≥ 20.

```bash
git clone <url-repo-ini> perpustakaan
cd perpustakaan
composer install
npm install
npm run build
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed    # akan menawarkan membuat database/database.sqlite, jawab "yes"
php artisan serve
```

Buka http://localhost:8000 lalu login dengan akun dari seeder:

- Email: `admin@perpustakaan.test`
- Password: `password`

Menggunakan MySQL: ubah `DB_CONNECTION=mysql` dan isi `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`, buat database-nya, lalu jalankan `php artisan migrate --seed`.

Menjalankan test:

```bash
php artisan test
```

## Anggota

| Nama | NIM |
|---|---|
| Bryan Tresna Megantara | 10124457 |

Dikerjakan secara individu.

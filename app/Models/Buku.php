<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = ['kategori_id', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'isbn', 'stok'];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    /** Stok dikurangi jumlah buku yang sedang dipinjam (status 'dipinjam'). */
    public function tersedia(?int $kecualiPeminjamanId = null): int
    {
        $dipinjam = $this->peminjaman()
            ->where('status', 'dipinjam')
            ->when($kecualiPeminjamanId, fn ($q) => $q->where('id', '!=', $kecualiPeminjamanId))
            ->count();

        return $this->stok - $dipinjam;
    }
}

<?php

namespace Tests\Feature;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerpustakaanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function login(): static
    {
        return $this->actingAs(User::first());
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        foreach (['/home', '/kategori', '/buku', '/anggota', '/peminjaman'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_admin_seeder_bisa_login(): void
    {
        $this->post('/login', ['email' => 'admin@perpustakaan.test', 'password' => 'password'])
            ->assertRedirect('/home');
        $this->assertAuthenticated();
    }

    public function test_semua_halaman_tampil(): void
    {
        $this->login();
        $urls = ['/home', '/buku?q=laskar'];
        foreach (['kategori' => Kategori::first(), 'buku' => Buku::first(), 'anggota' => Anggota::first(), 'peminjaman' => Peminjaman::first()] as $r => $model) {
            array_push($urls, route("$r.index"), route("$r.create"), route("$r.edit", $model));
        }
        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_crud_kategori(): void
    {
        $this->login()->post('/kategori', ['nama' => 'Sains'])->assertRedirect('/kategori');
        $k = Kategori::where('nama', 'Sains')->firstOrFail();

        $this->put("/kategori/{$k->id}", ['nama' => 'Sains Populer'])->assertRedirect('/kategori');
        $this->assertSame('Sains Populer', $k->fresh()->nama);

        $this->delete("/kategori/{$k->id}")->assertRedirect('/kategori');
        $this->assertModelMissing($k);
    }

    public function test_validasi_dan_data_unik(): void
    {
        $this->login();
        $this->post('/kategori', ['nama' => 'Fiksi'])->assertSessionHasErrors('nama'); // sudah ada
        $this->post('/buku', ['judul' => '', 'stok' => -1])->assertSessionHasErrors(['kategori_id', 'judul', 'penulis', 'stok']);
        $this->post('/anggota', ['kode_anggota' => 'AGT001', 'nama' => 'X', 'email' => 'bukan-email', 'no_hp' => 'abc'])
            ->assertSessionHasErrors(['kode_anggota', 'email', 'no_hp']);
        // edit dengan nilai unik miliknya sendiri tetap boleh
        $a = Anggota::first();
        $this->put("/anggota/{$a->id}", $a->only('kode_anggota', 'nama', 'email', 'no_hp'))->assertSessionHasNoErrors();
    }

    public function test_kategori_yang_punya_buku_tidak_bisa_dihapus(): void
    {
        $k = Kategori::has('buku')->first();
        $this->login()->delete("/kategori/{$k->id}")->assertSessionHas('error');
        $this->assertModelExists($k);
    }

    public function test_peminjaman_ditolak_jika_stok_habis(): void
    {
        $buku = Buku::create(['kategori_id' => Kategori::first()->id, 'judul' => 'Satu-satunya', 'penulis' => 'A', 'stok' => 1]);
        $data = ['buku_id' => $buku->id, 'anggota_id' => Anggota::first()->id, 'tanggal_pinjam' => '2026-12-01', 'status' => 'dipinjam'];

        $this->login()->post('/peminjaman', $data)->assertSessionHasNoErrors();
        $this->post('/peminjaman', $data)->assertSessionHasErrors('buku_id');

        // mengedit peminjaman yang sama tidak dihitung dobel
        $p = Peminjaman::where('buku_id', $buku->id)->first();
        $this->put("/peminjaman/{$p->id}", $data)->assertSessionHasNoErrors();

        // setelah dikembalikan, buku bisa dipinjam lagi
        $this->put("/peminjaman/{$p->id}", [...$data, 'status' => 'dikembalikan', 'tanggal_kembali' => '2026-12-03'])->assertSessionHasNoErrors();
        $this->post('/peminjaman', $data)->assertSessionHasNoErrors();
    }

    public function test_tanggal_kembali_tidak_boleh_sebelum_pinjam(): void
    {
        $this->login()->post('/peminjaman', [
            'buku_id' => Buku::first()->id, 'anggota_id' => Anggota::first()->id,
            'tanggal_pinjam' => '2026-12-05', 'tanggal_kembali' => '2026-12-01', 'status' => 'dikembalikan',
        ])->assertSessionHasErrors('tanggal_kembali');
    }
}

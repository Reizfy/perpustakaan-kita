@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Buku</h4>
        <a href="{{ route('buku.create') }}" class="btn btn-primary">+ Tambah Buku</a>
    </div>
    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul atau penulis...">
            <button class="btn btn-outline-secondary" type="submit">Cari</button>
        </div>
    </form>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>#</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Tahun</th><th>Stok</th><th>Tersedia</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($buku as $item)
                        @php($tersedia = $item->stok - $item->dipinjam_count)
                        <tr>
                            <td>{{ $buku->firstItem() + $loop->index }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->penulis }}</td>
                            <td><span class="badge text-bg-secondary">{{ $item->kategori->nama }}</span></td>
                            <td>{{ $item->tahun_terbit ?? '-' }}</td>
                            <td>{{ $item->stok }}</td>
                            <td><span class="badge text-bg-{{ $tersedia > 0 ? 'success' : 'danger' }}">{{ $tersedia }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('buku.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @include('partials.hapus', ['action' => route('buku.destroy', $item)])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $buku->links() }}</div>
</div>
@endsection

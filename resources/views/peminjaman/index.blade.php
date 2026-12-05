@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Peminjaman</h4>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Catat Peminjaman</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>#</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($peminjaman as $item)
                        <tr>
                            <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                            <td>{{ $item->anggota->nama }}</td>
                            <td>{{ $item->buku->judul }}</td>
                            <td>{{ $item->tanggal_pinjam->format('d-m-Y') }}</td>
                            <td>{{ $item->tanggal_kembali?->format('d-m-Y') ?? '-' }}</td>
                            <td><span class="badge text-bg-{{ $item->status === 'dipinjam' ? 'warning' : 'success' }}">{{ ucfirst($item->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('peminjaman.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @include('partials.hapus', ['action' => route('peminjaman.destroy', $item)])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $peminjaman->links() }}</div>
</div>
@endsection

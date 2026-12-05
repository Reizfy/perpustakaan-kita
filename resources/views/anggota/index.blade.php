@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Anggota</h4>
        <a href="{{ route('anggota.create') }}" class="btn btn-primary">+ Tambah Anggota</a>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>Kode</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Alamat</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $item)
                        <tr>
                            <td>{{ $item->kode_anggota }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->no_hp }}</td>
                            <td>{{ $item->alamat ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('anggota.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                @include('partials.hapus', ['action' => route('anggota.destroy', $item)])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $anggota->links() }}</div>
</div>
@endsection

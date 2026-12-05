@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Dashboard</h4>
    <div class="row g-3 mb-4">
        @foreach ($jumlah as $label => $nilai)
            <div class="col-6 col-md-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="text-muted small">{{ $label }}</div>
                        <div class="fs-2 fw-bold">{{ $nilai }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="card">
        <div class="card-header">Peminjaman Terbaru</div>
        <ul class="list-group list-group-flush">
            @forelse ($terbaru as $p)
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong>{{ $p->anggota->nama }}</strong> meminjam <em>{{ $p->buku->judul }}</em></span>
                    <span class="badge text-bg-{{ $p->status === 'dipinjam' ? 'warning' : 'success' }} align-self-center">{{ ucfirst($p->status) }}</span>
                </li>
            @empty
                <li class="list-group-item text-muted">Belum ada peminjaman.</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection

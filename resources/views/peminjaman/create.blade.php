@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Tambah Peminjaman</div>
        <div class="card-body">
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
                @include('peminjaman._form')
            </form>
        </div>
    </div>
</div>
@endsection

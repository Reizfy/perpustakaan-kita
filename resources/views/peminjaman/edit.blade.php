@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Edit Peminjaman</div>
        <div class="card-body">
            <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
                @csrf
                @method('PUT')
                @include('peminjaman._form')
            </form>
        </div>
    </div>
</div>
@endsection

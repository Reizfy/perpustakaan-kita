@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Tambah Buku</div>
        <div class="card-body">
            <form action="{{ route('buku.store') }}" method="POST">
                @csrf
                @include('buku._form')
            </form>
        </div>
    </div>
</div>
@endsection

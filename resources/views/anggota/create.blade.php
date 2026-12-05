@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Tambah Anggota</div>
        <div class="card-body">
            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf
                @include('anggota._form')
            </form>
        </div>
    </div>
</div>
@endsection

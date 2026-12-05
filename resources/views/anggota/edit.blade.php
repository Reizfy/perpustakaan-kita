@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Edit Anggota</div>
        <div class="card-body">
            <form action="{{ route('anggota.update', $anggota) }}" method="POST">
                @csrf
                @method('PUT')
                @include('anggota._form')
            </form>
        </div>
    </div>
</div>
@endsection

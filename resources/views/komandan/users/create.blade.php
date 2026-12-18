@extends('layouts.app')
@section('title','Tambah Pengguna')
@section('page-title','Tambah Pengguna')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card">
    <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Form Tambah Akun Pengurus</h6></div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            @include('komandan.users._form', ['user' => null])
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-danger px-4">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

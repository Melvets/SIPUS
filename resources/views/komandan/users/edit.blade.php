@extends('layouts.app')
@section('title','Edit Pengguna')
@section('page-title','Edit Pengguna')

@section('content')
<div class="row justify-content-center">
<div class="col-lg-6">
<div class="card">
    <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit Akun: {{ $user->name }}</h6></div>
    <div class="card-body">
        <form method="POST" action="{{ route('users.update', $user) }}">
            @csrf @method('PUT')
            @include('komandan.users._form', ['user' => $user])
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-danger px-4">Perbarui</button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

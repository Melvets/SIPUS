@extends('layouts.app')
@section('title','Edit Anggota')
@section('page-title','Edit Anggota')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit: {{ $anggota->nama }}</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('anggota.update', $anggota) }}" enctype="multipart/form-data">
@csrf @method('PUT')
@include('operasional.anggota._form', ['anggota' => $anggota])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Perbarui</button>
    <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

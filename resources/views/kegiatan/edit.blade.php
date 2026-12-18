@extends('layouts.app')
@section('title','Edit Kegiatan')
@section('page-title','Edit Kegiatan')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit: {{ $kegiatan->nama_kegiatan }}</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('kegiatan.update', $kegiatan) }}">
@csrf @method('PUT')
@include('kegiatan._form', ['kegiatan' => $kegiatan])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Perbarui</button>
    <a href="{{ route('kegiatan.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

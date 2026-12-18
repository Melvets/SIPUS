@extends('layouts.app')
@section('title','Tambah Barang')
@section('page-title','Tambah Barang & Aset')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Form Tambah Barang</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('barang-aset.store') }}">
@csrf
@include('logistik.barang-aset._form', ['barangAset' => null])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Simpan</button>
    <a href="{{ route('barang-aset.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

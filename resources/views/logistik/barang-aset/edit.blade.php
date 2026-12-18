@extends('layouts.app')
@section('title','Edit Barang')
@section('page-title','Edit Barang & Aset')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit: {{ $barangAset->nama_barang }}</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('barang-aset.update', $barangAset) }}">
@csrf @method('PUT')
@include('logistik.barang-aset._form', ['barangAset' => $barangAset])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Perbarui</button>
    <a href="{{ route('barang-aset.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

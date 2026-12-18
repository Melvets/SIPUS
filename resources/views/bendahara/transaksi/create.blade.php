@extends('layouts.app')
@section('title','Catat Transaksi')
@section('page-title','Catat Transaksi Dana')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Form Transaksi Dana</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('transaksi-dana.store') }}" enctype="multipart/form-data">
@csrf
@include('bendahara.transaksi._form', ['transaksiDana' => null])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Simpan</button>
    <a href="{{ route('transaksi-dana.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

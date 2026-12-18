@extends('layouts.app')
@section('title','Edit Transaksi')
@section('page-title','Edit Transaksi Dana')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit Transaksi</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('transaksi-dana.update', $transaksiDana) }}" enctype="multipart/form-data">
@csrf @method('PUT')
@include('bendahara.transaksi._form', ['transaksiDana' => $transaksiDana])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Perbarui</button>
    <a href="{{ route('transaksi-dana.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

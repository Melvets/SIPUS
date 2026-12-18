@extends('layouts.app')
@section('title','Edit Surat')
@section('page-title','Edit Surat')
@section('content')
<div class="row justify-content-center"><div class="col-lg-8">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit Surat</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('surat.update', $surat) }}" enctype="multipart/form-data">
@csrf @method('PUT')
@include('sekretaris.surat._form', ['surat' => $surat])
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Perbarui</button>
    <a href="{{ route('surat.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

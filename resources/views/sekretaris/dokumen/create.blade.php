@extends('layouts.app')
@section('title','Unggah Dokumen')
@section('page-title','Unggah Dokumen Kegiatan')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Form Unggah Dokumen</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('dokumen-kegiatan.store') }}" enctype="multipart/form-data">
@csrf
<div class="mb-3">
    <label class="form-label fw-semibold">Judul Dokumen <span class="text-danger">*</span></label>
    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" required>
    @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
    <select name="jenis" class="form-select @error('jenis') is-invalid @enderror" required>
        @foreach(['proposal'=>'Proposal','lpj'=>'LPJ','lainnya'=>'Lainnya'] as $v=>$l)
        <option value="{{ $v }}" {{ old('jenis')===$v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
    @error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Kegiatan Terkait</label>
    <select name="kegiatan_id" class="form-select">
        <option value="">-- Tidak ada --</option>
        @foreach($kegiatan as $k)
        <option value="{{ $k->id }}" {{ old('kegiatan_id')==$k->id ? 'selected' : '' }}>{{ $k->nama_kegiatan }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">File PDF <span class="text-danger">*</span></label>
    <input type="file" name="berkas" class="form-control @error('berkas') is-invalid @enderror" accept=".pdf" required>
    @error('berkas')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-danger px-4">Unggah</button>
    <a href="{{ route('dokumen-kegiatan.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

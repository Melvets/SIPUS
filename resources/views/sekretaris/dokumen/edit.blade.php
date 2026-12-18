@extends('layouts.app')
@section('title','Edit Dokumen')
@section('page-title','Edit Dokumen Kegiatan')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit: {{ $dokumenKegiatan->judul }}</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('dokumen-kegiatan.update', $dokumenKegiatan) }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="mb-3">
    <label class="form-label fw-semibold">Judul <span class="text-danger">*</span></label>
    <input type="text" name="judul" class="form-control" value="{{ old('judul', $dokumenKegiatan->judul) }}" required>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Jenis</label>
    <select name="jenis" class="form-select" required>
        @foreach(['proposal'=>'Proposal','lpj'=>'LPJ','lainnya'=>'Lainnya'] as $v=>$l)
        <option value="{{ $v }}" {{ old('jenis', $dokumenKegiatan->jenis)===$v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Kegiatan Terkait</label>
    <select name="kegiatan_id" class="form-select">
        <option value="">-- Tidak ada --</option>
        @foreach($kegiatan as $k)
        <option value="{{ $k->id }}" {{ old('kegiatan_id', $dokumenKegiatan->kegiatan_id)==$k->id ? 'selected' : '' }}>{{ $k->nama_kegiatan }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Ganti File PDF (opsional)</label>
    <input type="file" name="berkas" class="form-control" accept=".pdf">
    <div class="mt-1 small"><a href="{{ Storage::url($dokumenKegiatan->berkas) }}" target="_blank"><i class="bi bi-file-pdf text-danger"></i> File saat ini</a></div>
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-danger px-4">Perbarui</button>
    <a href="{{ route('dokumen-kegiatan.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

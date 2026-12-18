@extends('layouts.app')
@section('title','Tambah Delegasi')
@section('page-title','Tambah Penugasan')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Form Penugasan Delegasi</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('delegasi-kesehatan.store') }}">
@csrf
<div class="mb-3">
    <label class="form-label fw-semibold">Anggota <span class="text-danger">*</span></label>
    <select name="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
        <option value="">-- Pilih Anggota --</option>
        @foreach($anggota as $a)
        <option value="{{ $a->id }}" {{ old('anggota_id')==$a->id ? 'selected' : '' }}>{{ $a->nama }} ({{ $a->nim }})</option>
        @endforeach
    </select>
    @error('anggota_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Kegiatan Internal</label>
    <select name="kegiatan_id" class="form-select">
        <option value="">-- Tidak ada --</option>
        @foreach($kegiatan as $k)
        <option value="{{ $k->id }}" {{ old('kegiatan_id')==$k->id ? 'selected' : '' }}>{{ $k->nama_kegiatan }} ({{ $k->tanggal_mulai->format('d/m/Y') }})</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Pengajuan Eksternal</label>
    <select name="pengajuan_id" class="form-select">
        <option value="">-- Tidak ada --</option>
        @foreach($pengajuan as $pj)
        <option value="{{ $pj->id }}" {{ old('pengajuan_id')==$pj->id ? 'selected' : '' }}>{{ $pj->nama_acara }} ({{ $pj->tanggal_acara->format('d/m/Y') }})</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Peran</label>
    <input type="text" name="peran" class="form-control" value="{{ old('peran') }}" placeholder="Ketua Tim, Anggota, dll.">
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Catatan</label>
    <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-danger px-4">Simpan</button>
    <a href="{{ route('delegasi-kesehatan.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

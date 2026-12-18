@extends('layouts.app')
@section('title','Edit Delegasi')
@section('page-title','Edit Penugasan')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Edit Penugasan</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('delegasi-kesehatan.update', $delegasiKesehatan) }}">
@csrf @method('PUT')
<div class="mb-3">
    <label class="form-label fw-semibold">Anggota <span class="text-danger">*</span></label>
    <select name="anggota_id" class="form-select" required>
        @foreach($anggota as $a)
        <option value="{{ $a->id }}" {{ old('anggota_id',$delegasiKesehatan->anggota_id)==$a->id ? 'selected' : '' }}>{{ $a->nama }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Kegiatan Internal</label>
    <select name="kegiatan_id" class="form-select">
        <option value="">-- Tidak ada --</option>
        @foreach($kegiatan as $k)
        <option value="{{ $k->id }}" {{ old('kegiatan_id',$delegasiKesehatan->kegiatan_id)==$k->id ? 'selected' : '' }}>{{ $k->nama_kegiatan }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Pengajuan Eksternal</label>
    <select name="pengajuan_id" class="form-select">
        <option value="">-- Tidak ada --</option>
        @foreach($pengajuan as $pj)
        <option value="{{ $pj->id }}" {{ old('pengajuan_id',$delegasiKesehatan->pengajuan_id)==$pj->id ? 'selected' : '' }}>{{ $pj->nama_acara }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Peran</label>
    <input type="text" name="peran" class="form-control" value="{{ old('peran',$delegasiKesehatan->peran) }}">
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Status</label>
    <select name="status" class="form-select" required>
        @foreach(['ditugaskan'=>'Ditugaskan','selesai'=>'Selesai','dibatalkan'=>'Dibatalkan'] as $v=>$l)
        <option value="{{ $v }}" {{ old('status',$delegasiKesehatan->status)===$v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Catatan</label>
    <textarea name="catatan" class="form-control" rows="2">{{ old('catatan',$delegasiKesehatan->catatan) }}</textarea>
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-danger px-4">Perbarui</button>
    <a href="{{ route('delegasi-kesehatan.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

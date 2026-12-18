@extends('layouts.app')
@section('title','Edit Peminjaman')
@section('page-title','Edit Status Peminjaman')
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Update Status: {{ $peminjamanBarang->kode_peminjaman }}</h6></div>
<div class="card-body">
<div class="mb-3 p-3 bg-light rounded small">
    <strong>Peminjam:</strong> {{ $peminjamanBarang->nama_peminjam }}<br>
    <strong>Barang:</strong> {{ $peminjamanBarang->barang->nama_barang ?? '-' }} &times; {{ $peminjamanBarang->jumlah }}<br>
    <strong>Tgl Pinjam:</strong> {{ $peminjamanBarang->tanggal_pinjam->format('d/m/Y') }}
</div>
<form method="POST" action="{{ route('peminjaman-barang.update', $peminjamanBarang) }}">
@csrf @method('PUT')
<div class="mb-3">
    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
    <select name="status" class="form-select" required>
        @foreach(['dipinjam'=>'Dipinjam','dikembalikan'=>'Dikembalikan','terlambat'=>'Terlambat'] as $v=>$l)
        <option value="{{ $v }}" {{ old('status',$peminjamanBarang->status)===$v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Tanggal Kembali Aktual</label>
    <input type="date" name="tanggal_kembali_aktual" class="form-control" value="{{ old('tanggal_kembali_aktual', $peminjamanBarang->tanggal_kembali_aktual?->format('Y-m-d')) }}">
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Kondisi Saat Dikembalikan</label>
    <select name="kondisi_kembali" class="form-select">
        <option value="">--</option>
        @foreach(['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat'] as $v=>$l)
        <option value="{{ $v }}" {{ old('kondisi_kembali',$peminjamanBarang->kondisi_kembali)===$v ? 'selected' : '' }}>{{ $l }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $peminjamanBarang->keterangan) }}</textarea>
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-danger px-4">Simpan</button>
    <a href="{{ route('peminjaman-barang.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

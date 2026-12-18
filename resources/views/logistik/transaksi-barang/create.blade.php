@extends('layouts.app')
@section('title','Catat Mutasi')
@section('page-title','Catat Mutasi Barang')
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Form Mutasi Barang</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('transaksi-barang.store') }}">
@csrf
<div class="mb-3">
    <label class="form-label fw-semibold">Barang <span class="text-danger">*</span></label>
    <select name="barang_aset_id" class="form-select @error('barang_aset_id') is-invalid @enderror" required>
        <option value="">-- Pilih Barang --</option>
        @foreach($barang as $b)
        <option value="{{ $b->id }}" {{ old('barang_aset_id')==$b->id ? 'selected' : '' }}>
            {{ $b->nama_barang }} (Stok: {{ $b->stok }} {{ $b->satuan }})
        </option>
        @endforeach
    </select>
    @error('barang_aset_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Jenis <span class="text-danger">*</span></label>
    <select name="jenis" class="form-select" required>
        <option value="masuk" {{ old('jenis')==='masuk' ? 'selected' : '' }}>Barang Masuk</option>
        <option value="keluar" {{ old('jenis')==='keluar' ? 'selected' : '' }}>Barang Keluar</option>
    </select>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
    <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah') }}" min="1" required>
    @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
</div>
<div class="mb-3">
    <label class="form-label fw-semibold">Keterangan</label>
    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}">
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-danger px-4">Simpan</button>
    <a href="{{ route('transaksi-barang.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

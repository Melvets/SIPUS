@extends('layouts.app')
@section('title','Catat Peminjaman')
@section('page-title','Catat Peminjaman')
@section('content')
<div class="row justify-content-center"><div class="col-lg-7">
<div class="card"><div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Form Peminjaman Barang</h6></div>
<div class="card-body">
<form method="POST" action="{{ route('peminjaman-barang.store') }}">
@csrf
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold">Nama Peminjam <span class="text-danger">*</span></label>
        <input type="text" name="nama_peminjam" class="form-control @error('nama_peminjam') is-invalid @enderror" value="{{ old('nama_peminjam') }}" required>
        @error('nama_peminjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold">No. HP Peminjam</label>
        <input type="text" name="no_hp_peminjam" class="form-control" value="{{ old('no_hp_peminjam') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Barang <span class="text-danger">*</span></label>
        <select name="barang_aset_id" class="form-select @error('barang_aset_id') is-invalid @enderror" required>
            <option value="">-- Pilih Barang --</option>
            @foreach($barang as $b)
            <option value="{{ $b->id }}" {{ old('barang_aset_id')==$b->id ? 'selected' : '' }}>
                {{ $b->nama_barang }} (Stok tersedia: {{ $b->stok }} {{ $b->satuan }})
            </option>
            @endforeach
        </select>
        @error('barang_aset_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Jumlah <span class="text-danger">*</span></label>
        <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah') }}" min="1" required>
        @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Tanggal Pinjam <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_pinjam" class="form-control" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Rencana Kembali</label>
        <input type="date" name="tanggal_kembali_rencana" class="form-control" value="{{ old('tanggal_kembali_rencana') }}">
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
    </div>
</div>
<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-danger px-4">Simpan</button>
    <a href="{{ route('peminjaman-barang.index') }}" class="btn btn-secondary">Batal</a>
</div>
</form>
</div></div>
</div></div>
@endsection

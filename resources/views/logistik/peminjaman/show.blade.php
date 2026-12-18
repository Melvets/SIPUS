@extends('layouts.app')
@section('title','Detail Peminjaman')
@section('page-title','Detail Peminjaman')
@section('content')
<div class="row justify-content-center"><div class="col-lg-6">
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between">
        <h6 class="fw-bold mb-0">{{ $peminjamanBarang->kode_peminjaman }}</h6>
        <span class="badge bg-{{ $peminjamanBarang->status_badge }}">{{ ucfirst($peminjamanBarang->status) }}</span>
    </div>
    <div class="card-body">
        <table class="table table-sm table-borderless">
            <tr><th>Peminjam</th><td>{{ $peminjamanBarang->nama_peminjam }}</td></tr>
            <tr><th>No. HP</th><td>{{ $peminjamanBarang->no_hp_peminjam ?? '-' }}</td></tr>
            <tr><th>Barang</th><td>{{ $peminjamanBarang->barang->nama_barang ?? '-' }}</td></tr>
            <tr><th>Jumlah</th><td>{{ $peminjamanBarang->jumlah }} {{ $peminjamanBarang->barang?->satuan }}</td></tr>
            <tr><th>Tgl Pinjam</th><td>{{ $peminjamanBarang->tanggal_pinjam->format('d/m/Y') }}</td></tr>
            <tr><th>Rencana Kembali</th><td>{{ $peminjamanBarang->tanggal_kembali_rencana?->format('d/m/Y') ?? '-' }}</td></tr>
            <tr><th>Aktual Kembali</th><td>{{ $peminjamanBarang->tanggal_kembali_aktual?->format('d/m/Y') ?? '-' }}</td></tr>
            <tr><th>Kondisi Kembali</th><td>{{ $peminjamanBarang->kondisi_kembali ?? '-' }}</td></tr>
            <tr><th>Keterangan</th><td>{{ $peminjamanBarang->keterangan ?? '-' }}</td></tr>
        </table>
        <a href="{{ route('peminjaman-barang.edit', $peminjamanBarang) }}" class="btn btn-sm btn-outline-primary">Update Status</a>
        <a href="{{ route('peminjaman-barang.index') }}" class="btn btn-sm btn-secondary ms-1">Kembali</a>
    </div>
</div>
</div></div>
@endsection

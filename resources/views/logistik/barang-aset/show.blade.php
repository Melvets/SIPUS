@extends('layouts.app')
@section('title','Detail Barang')
@section('page-title','Detail Barang')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card p-3">
            <h6 class="fw-bold mb-3">{{ $barangAset->nama_barang }}</h6>
            <table class="table table-sm table-borderless">
                <tr><th>Kode</th><td><code>{{ $barangAset->kode_barang }}</code></td></tr>
                <tr><th>Kategori</th><td>{{ $barangAset->kategori ?? '-' }}</td></tr>
                <tr><th>Stok</th><td class="fw-bold fs-5">{{ $barangAset->stok }} {{ $barangAset->satuan }}</td></tr>
                <tr><th>Kondisi</th><td><span class="badge bg-{{ $barangAset->kondisi_badge }}">{{ $barangAset->kondisi_label }}</span></td></tr>
                <tr><th>Lokasi</th><td>{{ $barangAset->lokasi_penyimpanan ?? '-' }}</td></tr>
            </table>
            <a href="{{ route('barang-aset.edit', $barangAset) }}" class="btn btn-sm btn-outline-primary">Edit</a>
            <a href="{{ route('barang-aset.index') }}" class="btn btn-sm btn-secondary ms-1">Kembali</a>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-white py-2"><h6 class="fw-bold mb-0">Riwayat Mutasi</h6></div>
            <div class="card-body p-0">
                @forelse($barangAset->transaksi->take(10) as $t)
                <div class="border-bottom px-3 py-2 d-flex justify-content-between small">
                    <span><span class="badge bg-{{ $t->jenis==='masuk'?'success':'danger' }}">{{ ucfirst($t->jenis) }}</span> {{ $t->keterangan }}</span>
                    <span class="fw-bold">{{ $t->jumlah }} {{ $barangAset->satuan }} &middot; {{ $t->tanggal->format('d/m/Y') }}</span>
                </div>
                @empty
                <div class="text-muted text-center py-3 small">Belum ada mutasi.</div>
                @endforelse
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-white py-2"><h6 class="fw-bold mb-0">Riwayat Peminjaman</h6></div>
            <div class="card-body p-0">
                @forelse($barangAset->peminjaman->take(10) as $p)
                <div class="border-bottom px-3 py-2 d-flex justify-content-between small">
                    <span>{{ $p->nama_peminjam }} &middot; {{ $p->jumlah }} {{ $barangAset->satuan }}</span>
                    <span><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></span>
                </div>
                @empty
                <div class="text-muted text-center py-3 small">Belum ada peminjaman.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

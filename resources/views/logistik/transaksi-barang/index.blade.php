@extends('layouts.app')
@section('title','Mutasi Barang')
@section('page-title','Mutasi Barang Masuk & Keluar')
@section('content')
<x-page-header title="Transaksi Barang">
    <a href="{{ route('transaksi-barang.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Catat Mutasi</a>
</x-page-header>
<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-3">
        <select name="jenis" class="form-select">
            <option value="">Semua</option>
            <option value="masuk" {{ $jenis==='masuk' ? 'selected' : '' }}>Masuk</option>
            <option value="keluar" {{ $jenis==='keluar' ? 'selected' : '' }}>Keluar</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $t->barang->nama_barang ?? '-' }}</td>
                    <td><span class="badge bg-{{ $t->jenis==='masuk'?'success':'danger' }}">{{ ucfirst($t->jenis) }}</span></td>
                    <td>{{ $t->jumlah }} {{ $t->barang?->satuan }}</td>
                    <td>{{ $t->keterangan ?? '-' }}</td>
                    <td>
                        <form method="POST" action="{{ route('transaksi-barang.destroy', $t) }}" class="d-inline"
                            onsubmit="return confirm('Hapus dan kembalikan stok?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksi->hasPages())<div class="card-footer">{{ $transaksi->links() }}</div>@endif
</div>
@endsection

@extends('layouts.app')
@section('title','Barang & Aset')
@section('page-title','Barang & Aset')
@section('content')
<x-page-header title="Inventaris Barang & Aset">
    <a href="{{ route('barang-aset.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</x-page-header>
<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-5"><input type="text" name="search" class="form-control" placeholder="Cari nama / kode barang..." value="{{ $search }}"></div>
    <div class="col-sm-3">
        <select name="kondisi" class="form-select">
            <option value="">Semua Kondisi</option>
            @foreach(['baik'=>'Baik','rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat','tidak_layak'=>'Tidak Layak'] as $v=>$l)
            <option value="{{ $v }}" {{ $kondisi===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Kondisi</th><th>Lokasi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($barang as $b)
                <tr>
                    <td><code>{{ $b->kode_barang }}</code></td>
                    <td class="fw-semibold">{{ $b->nama_barang }}</td>
                    <td>{{ $b->kategori ?? '-' }}</td>
                    <td>{{ $b->stok }} {{ $b->satuan }}</td>
                    <td><span class="badge bg-{{ $b->kondisi_badge }}">{{ $b->kondisi_label }}</span></td>
                    <td>{{ $b->lokasi_penyimpanan ?? '-' }}</td>
                    <td>
                        <a href="{{ route('barang-aset.show', $b) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('barang-aset.edit', $b) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('barang-aset.destroy', $b) }}" class="d-inline"
                            onsubmit="return confirm('Hapus barang ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barang->hasPages())<div class="card-footer">{{ $barang->links() }}</div>@endif
</div>
@endsection

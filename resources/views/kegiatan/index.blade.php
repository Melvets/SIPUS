@extends('layouts.app')
@section('title','Kegiatan')
@section('page-title','Daftar Kegiatan')
@section('content')
<x-page-header title="Kelola Kegiatan">
    <a href="{{ route('kegiatan.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</x-page-header>
<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-4"><input type="text" name="search" class="form-control" placeholder="Cari kegiatan..." value="{{ $search }}"></div>
    <div class="col-sm-2">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            @foreach(['direncanakan'=>'Direncanakan','disetujui'=>'Disetujui','ditolak'=>'Ditolak','selesai'=>'Selesai'] as $v=>$l)
            <option value="{{ $v }}" {{ $status===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-2"><input type="number" name="tahun" class="form-control" placeholder="Tahun" value="{{ $tahun }}"></div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Nama Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Jenis</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($kegiatan as $k)
                <tr>
                    <td class="fw-semibold">{{ $k->nama_kegiatan }}</td>
                    <td>{{ $k->tanggal_mulai->format('d/m/Y') }}</td>
                    <td>{{ $k->lokasi ?? '-' }}</td>
                    <td><span class="badge bg-{{ $k->jenis==='internal'?'primary':'warning text-dark' }}">{{ ucfirst($k->jenis) }}</span></td>
                    <td><span class="badge bg-{{ $k->status_badge }}">{{ $k->status_label }}</span></td>
                    <td>
                        <a href="{{ route('kegiatan.show', $k) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('kegiatan.edit', $k) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('kegiatan.destroy', $k) }}" class="d-inline"
                            onsubmit="return confirm('Hapus kegiatan ini?')">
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
    @if($kegiatan->hasPages())<div class="card-footer">{{ $kegiatan->links() }}</div>@endif
</div>
@endsection

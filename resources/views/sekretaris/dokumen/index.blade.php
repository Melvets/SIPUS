@extends('layouts.app')
@section('title','Dokumen Kegiatan')
@section('page-title','Dokumen Kegiatan')
@section('content')
<x-page-header title="Arsip Dokumen Kegiatan">
    <a href="{{ route('dokumen-kegiatan.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Unggah</a>
</x-page-header>
<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-3">
        <select name="jenis" class="form-select">
            <option value="">Semua Jenis</option>
            @foreach(['proposal'=>'Proposal','lpj'=>'LPJ','lainnya'=>'Lainnya'] as $v=>$l)
            <option value="{{ $v }}" {{ $jenis===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-sm-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            @foreach(['menunggu'=>'Menunggu','disetujui'=>'Disetujui','revisi'=>'Revisi','ditolak'=>'Ditolak'] as $v=>$l)
            <option value="{{ $v }}" {{ $status===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Judul</th><th>Jenis</th><th>Kegiatan</th><th>Status</th><th>Berkas</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($dokumen as $d)
                <tr>
                    <td>{{ $d->judul }}</td>
                    <td><span class="badge bg-secondary">{{ $d->jenis_label }}</span></td>
                    <td>{{ $d->kegiatan?->nama_kegiatan ?? '-' }}</td>
                    <td><span class="badge bg-{{ $d->status_badge }}">{{ ucfirst($d->status) }}</span></td>
                    <td><a href="{{ Storage::url($d->berkas) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-pdf"></i></a></td>
                    <td>
                        <a href="{{ route('dokumen-kegiatan.edit', $d) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('dokumen-kegiatan.destroy', $d) }}" class="d-inline"
                            onsubmit="return confirm('Hapus dokumen ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada dokumen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($dokumen->hasPages())<div class="card-footer">{{ $dokumen->links() }}</div>@endif
</div>
@endsection

@extends('layouts.app')
@section('title','Detail Kegiatan')
@section('page-title','Detail Kegiatan')
@section('content')
<div class="row g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <h6 class="fw-bold mb-0">Info Kegiatan</h6>
                <span class="badge bg-{{ $kegiatan->status_badge }}">{{ $kegiatan->status_label }}</span>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><th>Nama</th><td>{{ $kegiatan->nama_kegiatan }}</td></tr>
                    <tr><th>Tanggal</th><td>{{ $kegiatan->tanggal_mulai->format('d/m/Y') }}@if($kegiatan->tanggal_selesai) – {{ $kegiatan->tanggal_selesai->format('d/m/Y') }}@endif</td></tr>
                    <tr><th>Lokasi</th><td>{{ $kegiatan->lokasi ?? '-' }}</td></tr>
                    <tr><th>Jenis</th><td>{{ ucfirst($kegiatan->jenis) }}</td></tr>
                    <tr><th>Deskripsi</th><td>{{ $kegiatan->deskripsi ?? '-' }}</td></tr>
                </table>
                <a href="{{ route('kegiatan.edit', $kegiatan) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                <a href="{{ route('kegiatan.index') }}" class="btn btn-sm btn-secondary ms-1">Kembali</a>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card mb-3">
            <div class="card-header bg-white py-2"><h6 class="fw-bold mb-0">Dokumen ({{ $kegiatan->dokumen->count() }})</h6></div>
            <div class="card-body p-0">
                @forelse($kegiatan->dokumen as $d)
                <div class="border-bottom px-3 py-2 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold small">{{ $d->judul }}</div>
                        <span class="badge bg-secondary" style="font-size:.65rem">{{ $d->jenis_label }}</span>
                        <span class="badge bg-{{ $d->status_badge }}" style="font-size:.65rem">{{ ucfirst($d->status) }}</span>
                    </div>
                    <a href="{{ Storage::url($d->berkas) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-pdf"></i></a>
                </div>
                @empty
                <div class="text-muted text-center py-3 small">Belum ada dokumen.</div>
                @endforelse
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-white py-2"><h6 class="fw-bold mb-0">Tim ({{ $kegiatan->delegasi->count() }})</h6></div>
            <div class="card-body p-0">
                @forelse($kegiatan->delegasi as $d)
                <div class="border-bottom px-3 py-2 small">
                    <strong>{{ $d->anggota->nama ?? '-' }}</strong> — {{ $d->peran ?? 'Anggota' }}
                </div>
                @empty
                <div class="text-muted text-center py-3 small">Belum ada penugasan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title','Detail Anggota')
@section('page-title','Detail Anggota')
@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center p-4">
            @if($anggota->foto)
                <img src="{{ Storage::url($anggota->foto) }}" class="rounded-circle mx-auto mb-3" width="100" height="100" style="object-fit:cover">
            @else
                <div class="bg-danger bg-opacity-10 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:100px;height:100px;font-size:2.5rem">👤</div>
            @endif
            <h6 class="fw-bold">{{ $anggota->nama }}</h6>
            <span class="badge bg-{{ $anggota->status==='aktif'?'success':($anggota->status==='pengurus'?'primary':'secondary') }}">{{ $anggota->status_label }}</span>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header bg-white"><h6 class="fw-bold mb-0">Data Diri</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><th style="width:35%">NIM</th><td>{{ $anggota->nim }}</td></tr>
                    <tr><th>Jenis Kelamin</th><td>{{ $anggota->jenis_kelamin_label }}</td></tr>
                    <tr><th>Angkatan</th><td>{{ $anggota->angkatan }}</td></tr>
                    <tr><th>Jabatan</th><td>{{ $anggota->jabatan ?? '-' }}</td></tr>
                    <tr><th>No. HP</th><td>{{ $anggota->no_hp ?? '-' }}</td></tr>
                    <tr><th>Email</th><td>{{ $anggota->email ?? '-' }}</td></tr>
                    <tr><th>Alamat</th><td>{{ $anggota->alamat ?? '-' }}</td></tr>
                </table>
                <a href="{{ route('anggota.edit', $anggota) }}" class="btn btn-sm btn-outline-primary">Edit Data</a>
                <a href="{{ route('anggota.index') }}" class="btn btn-sm btn-secondary ms-1">Kembali</a>
            </div>
        </div>
        <div class="card">
            <div class="card-header bg-white"><h6 class="fw-bold mb-0">Riwayat Pelatihan ({{ $anggota->pelatihan->count() }})</h6></div>
            <div class="card-body p-0">
                @forelse($anggota->pelatihan as $p)
                <div class="border-bottom px-3 py-2">
                    <div class="fw-semibold small">{{ $p->nama_pelatihan }}</div>
                    <div class="text-muted small">{{ $p->jenis_label }} &middot; {{ $p->tanggal_mulai->format('d/m/Y') }}</div>
                </div>
                @empty
                <div class="text-muted text-center py-3 small">Belum ada riwayat pelatihan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

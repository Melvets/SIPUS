@extends('layouts.app')
@section('title','Delegasi Kesehatan')
@section('page-title','Delegasi Tim Kesehatan')
@section('content')
<x-page-header title="Data Penugasan Delegasi">
    <a href="{{ route('delegasi-kesehatan.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</x-page-header>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Anggota</th><th>Kegiatan/Pengajuan</th><th>Peran</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($delegasi as $d)
                <tr>
                    <td>{{ $d->anggota->nama ?? '-' }}</td>
                    <td>
                        @if($d->kegiatan) <span class="badge bg-primary">Kegiatan:</span> {{ $d->kegiatan->nama_kegiatan }} @endif
                        @if($d->pengajuan) <span class="badge bg-warning text-dark">Eksternal:</span> {{ $d->pengajuan->nama_acara }} @endif
                    </td>
                    <td>{{ $d->peran ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $d->status==='ditugaskan'?'primary':($d->status==='selesai'?'success':'secondary') }}">
                            {{ ucfirst($d->status) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('delegasi-kesehatan.edit', $d) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('delegasi-kesehatan.destroy', $d) }}" class="d-inline"
                            onsubmit="return confirm('Hapus penugasan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($delegasi->hasPages())<div class="card-footer">{{ $delegasi->links() }}</div>@endif
</div>
@endsection

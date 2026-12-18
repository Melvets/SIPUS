@extends('layouts.app')
@section('title','Arsip Surat')
@section('page-title','Arsip Surat')
@section('content')
<x-page-header title="Daftar Surat">
    <a href="{{ route('surat.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah Surat</a>
</x-page-header>
<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-5"><input type="text" name="search" class="form-control" placeholder="Cari nomor / perihal..." value="{{ $search }}"></div>
    <div class="col-sm-3">
        <select name="jenis" class="form-select">
            <option value="">Semua</option>
            <option value="masuk" {{ $jenis==='masuk' ? 'selected' : '' }}>Surat Masuk</option>
            <option value="keluar" {{ $jenis==='keluar' ? 'selected' : '' }}>Surat Keluar</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>No. Surat</th><th>Perihal</th><th>Jenis</th><th>Tanggal</th><th>Pengirim/Tujuan</th><th>Berkas</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($surat as $s)
                <tr>
                    <td><code>{{ $s->nomor_surat }}</code></td>
                    <td>{{ $s->perihal }}</td>
                    <td><span class="badge bg-{{ $s->jenis==='masuk'?'primary':'success' }}">{{ $s->jenis_label }}</span></td>
                    <td>{{ $s->tanggal_surat->format('d/m/Y') }}</td>
                    <td>{{ $s->pengirim ?? $s->tujuan ?? '-' }}</td>
                    <td>
                        @if($s->berkas)
                        <a href="{{ Storage::url($s->berkas) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-file-pdf"></i>
                        </a>
                        @else — @endif
                    </td>
                    <td>
                        <a href="{{ route('surat.edit', $s) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('surat.destroy', $s) }}" class="d-inline"
                            onsubmit="return confirm('Hapus surat ini?')">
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
    @if($surat->hasPages())<div class="card-footer">{{ $surat->links() }}</div>@endif
</div>
@endsection

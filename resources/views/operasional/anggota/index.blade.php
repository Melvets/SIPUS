@extends('layouts.app')
@section('title','Data Anggota')
@section('page-title','Data Anggota')

@section('content')
<x-page-header title="Daftar Anggota">
    <a href="{{ route('anggota.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah Anggota</a>
</x-page-header>

<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-6 col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari nama / NIM..." value="{{ $search }}">
    </div>
    <div class="col-sm-4 col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="aktif" {{ $status==='aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak_aktif" {{ $status==='tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            <option value="pengurus" {{ $status==='pengurus' ? 'selected' : '' }}>Pengurus</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>NIM</th><th>Nama</th><th>JK</th><th>Angkatan</th><th>Status</th><th>No. HP</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($anggota as $a)
                <tr>
                    <td><code>{{ $a->nim }}</code></td>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->jenis_kelamin_label }}</td>
                    <td>{{ $a->angkatan }}</td>
                    <td><span class="badge bg-{{ $a->status==='aktif'?'success':($a->status==='pengurus'?'primary':'secondary') }}">{{ $a->status_label }}</span></td>
                    <td>{{ $a->no_hp ?? '-' }}</td>
                    <td>
                        <a href="{{ route('anggota.show', $a) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('anggota.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('anggota.destroy', $a) }}" class="d-inline"
                            onsubmit="return confirm('Hapus anggota {{ $a->nama }}?')">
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
    @if($anggota->hasPages())<div class="card-footer">{{ $anggota->links() }}</div>@endif
</div>
@endsection

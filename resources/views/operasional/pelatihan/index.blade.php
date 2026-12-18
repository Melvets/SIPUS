@extends('layouts.app')
@section('title','Pelatihan')
@section('page-title','Riwayat Pelatihan')
@section('content')
<x-page-header title="Data Pelatihan">
    <a href="{{ route('pelatihan.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Tambah</a>
</x-page-header>
<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-5"><input type="text" name="search" class="form-control" placeholder="Cari pelatihan / nama anggota..." value="{{ $search }}"></div>
    <div class="col-sm-3">
        <select name="jenis" class="form-select">
            <option value="">Semua Jenis</option>
            @foreach(['diklap'=>'Diklap','diklat'=>'Diklat','spesialisasi'=>'Spesialisasi','lainnya'=>'Lainnya'] as $v=>$l)
            <option value="{{ $v }}" {{ $jenis===$v ? 'selected' : '' }}>{{ $l }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Anggota</th><th>Nama Pelatihan</th><th>Jenis</th><th>Tanggal</th><th>Penyelenggara</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pelatihan as $p)
                <tr>
                    <td>{{ $p->anggota->nama ?? '-' }}</td>
                    <td>{{ $p->nama_pelatihan }}</td>
                    <td><span class="badge bg-info text-dark">{{ $p->jenis_label }}</span></td>
                    <td>{{ $p->tanggal_mulai->format('d/m/Y') }}</td>
                    <td>{{ $p->penyelenggara ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pelatihan.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('pelatihan.destroy', $p) }}" class="d-inline"
                            onsubmit="return confirm('Hapus data ini?')">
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
    @if($pelatihan->hasPages())<div class="card-footer">{{ $pelatihan->links() }}</div>@endif
</div>
@endsection

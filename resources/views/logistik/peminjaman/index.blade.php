@extends('layouts.app')
@section('title','Peminjaman')
@section('page-title','Peminjaman Barang')
@section('content')
<x-page-header title="Administrasi Peminjaman">
    <a href="{{ route('peminjaman-barang.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Catat Peminjaman</a>
</x-page-header>
<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-3">
        <select name="status" class="form-select">
            <option value="">Semua Status</option>
            <option value="dipinjam" {{ $status==='dipinjam' ? 'selected' : '' }}>Dipinjam</option>
            <option value="dikembalikan" {{ $status==='dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            <option value="terlambat" {{ $status==='terlambat' ? 'selected' : '' }}>Terlambat</option>
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Kode</th><th>Peminjam</th><th>Barang</th><th>Jml</th><th>Tgl Pinjam</th><th>Rencana Kembali</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $p)
                <tr>
                    <td><code>{{ $p->kode_peminjaman }}</code></td>
                    <td>{{ $p->nama_peminjam }}</td>
                    <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $p->jumlah }}</td>
                    <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td>{{ $p->tanggal_kembali_rencana?->format('d/m/Y') ?? '-' }}</td>
                    <td><span class="badge bg-{{ $p->status_badge }}">{{ ucfirst($p->status) }}</span></td>
                    <td>
                        <a href="{{ route('peminjaman-barang.show', $p) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('peminjaman-barang.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('peminjaman-barang.destroy', $p) }}" class="d-inline"
                            onsubmit="return confirm('Hapus catatan ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($peminjaman->hasPages())<div class="card-footer">{{ $peminjaman->links() }}</div>@endif
</div>
@endsection

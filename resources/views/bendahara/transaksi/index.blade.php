@extends('layouts.app')
@section('title','Transaksi Dana')
@section('page-title','Transaksi Dana')
@section('content')
<x-page-header title="Laporan Keuangan">
    <a href="{{ route('transaksi-dana.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Catat Transaksi</a>
</x-page-header>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-success">
            <div class="card-body d-flex gap-3 align-items-center">
                <div class="fs-2 text-success"><i class="bi bi-arrow-down-circle"></i></div>
                <div><div class="text-muted small">Total Masuk</div><div class="fw-bold">Rp {{ number_format($totalMasuk,0,',','.') }}</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-danger">
            <div class="card-body d-flex gap-3 align-items-center">
                <div class="fs-2 text-danger"><i class="bi bi-arrow-up-circle"></i></div>
                <div><div class="text-muted small">Total Keluar</div><div class="fw-bold">Rp {{ number_format($totalKeluar,0,',','.') }}</div></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-primary">
            <div class="card-body d-flex gap-3 align-items-center">
                <div class="fs-2 text-primary"><i class="bi bi-wallet2"></i></div>
                <div><div class="text-muted small">Saldo</div><div class="fw-bold">Rp {{ number_format($totalMasuk - $totalKeluar,0,',','.') }}</div></div>
            </div>
        </div>
    </div>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-sm-3">
        <select name="jenis" class="form-select">
            <option value="">Semua</option>
            <option value="masuk" {{ $jenis==='masuk' ? 'selected' : '' }}>Dana Masuk</option>
            <option value="keluar" {{ $jenis==='keluar' ? 'selected' : '' }}>Dana Keluar</option>
        </select>
    </div>
    <div class="col-sm-2">
        <select name="bulan" class="form-select">
            <option value="">Semua Bulan</option>
            @for($m=1; $m<=12; $m++)
            <option value="{{ $m }}" {{ $bulan==$m ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m',$m)->format('F') }}</option>
            @endfor
        </select>
    </div>
    <div class="col-sm-2">
        <input type="number" name="tahun" class="form-control" value="{{ $tahun }}" placeholder="Tahun">
    </div>
    <div class="col-auto"><button class="btn btn-outline-secondary">Filter</button></div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Tanggal</th><th>Keterangan</th><th>Jenis</th><th>Jumlah</th><th>Kategori</th><th>Status</th><th>Nota</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($transaksi as $t)
                <tr>
                    <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $t->keterangan }}</td>
                    <td><span class="badge bg-{{ $t->jenis==='masuk'?'success':'danger' }}">{{ $t->jenis_label }}</span></td>
                    <td class="fw-semibold">Rp {{ number_format($t->jumlah,0,',','.') }}</td>
                    <td>{{ $t->kategori ?? '-' }}</td>
                    <td><span class="badge bg-{{ $t->status_badge }}">{{ ucfirst($t->status) }}</span></td>
                    <td>
                        @if($t->bukti_nota)
                        <a href="{{ Storage::url($t->bukti_nota) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-paperclip"></i></a>
                        @else — @endif
                    </td>
                    <td>
                        <a href="{{ route('transaksi-dana.edit', $t) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('transaksi-dana.destroy', $t) }}" class="d-inline"
                            onsubmit="return confirm('Hapus transaksi ini?')">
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
    @if($transaksi->hasPages())<div class="card-footer">{{ $transaksi->links() }}</div>@endif
</div>
@endsection

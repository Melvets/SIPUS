@extends('layouts.public')
@section('title', 'Cek Status Pengajuan')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-danger text-white py-3">
                        <h5 class="mb-0"><i class="bi bi-search me-2"></i>Cek Status Pengajuan Tim Kesehatan</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="GET" action="{{ route('public.cek-pengajuan') }}">
                            <div class="input-group mb-3">
                                <input type="text" name="kode" class="form-control form-control-lg"
                                    placeholder="Masukkan kode pengajuan (PTK-...)"
                                    value="{{ $kode ?? '' }}" required>
                                <button class="btn btn-danger" type="submit">
                                    <i class="bi bi-search"></i> Cek
                                </button>
                            </div>
                        </form>

                        @if($kode && !$pengajuan)
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Kode pengajuan <strong>{{ $kode }}</strong> tidak ditemukan.
                            </div>
                        @endif

                        @if($pengajuan)
                        <div class="border rounded p-3">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h6 class="fw-bold mb-0">{{ $pengajuan->nama_acara }}</h6>
                                    <small class="text-muted">{{ $pengajuan->kode_pengajuan }}</small>
                                </div>
                                <span class="badge bg-{{ $pengajuan->status_badge }} fs-6">
                                    {{ $pengajuan->status_label }}
                                </span>
                            </div>
                            <table class="table table-sm table-borderless">
                                <tr><th class="w-40 text-muted small">Pemohon</th><td>{{ $pengajuan->nama_pemohon }}</td></tr>
                                <tr><th class="text-muted small">Instansi</th><td>{{ $pengajuan->instansi_pemohon ?? '-' }}</td></tr>
                                <tr><th class="text-muted small">Tanggal Acara</th><td>{{ $pengajuan->tanggal_acara->translatedFormat('d F Y') }}</td></tr>
                                <tr><th class="text-muted small">Lokasi</th><td>{{ $pengajuan->lokasi_acara }}</td></tr>
                                <tr><th class="text-muted small">Personil Diminta</th><td>{{ $pengajuan->jumlah_personil_dibutuhkan ?? '-' }} orang</td></tr>
                                <tr><th class="text-muted small">Diajukan</th><td>{{ $pengajuan->created_at->format('d/m/Y H:i') }}</td></tr>
                                @if($pengajuan->catatan_komandan)
                                <tr><th class="text-muted small">Catatan</th><td>{{ $pengajuan->catatan_komandan }}</td></tr>
                                @endif
                            </table>
                            @if($pengajuan->status === 'disetujui')
                                <div class="alert alert-success py-2 mb-0 small">
                                    <i class="bi bi-check-circle me-1"></i>Pengajuan Anda telah <strong>disetujui</strong>. Tim KSR PMI USM akan menghubungi Anda.
                                </div>
                            @elseif($pengajuan->status === 'ditolak')
                                <div class="alert alert-danger py-2 mb-0 small">
                                    <i class="bi bi-x-circle me-1"></i>Pengajuan <strong>tidak dapat dipenuhi</strong>. Hubungi kami untuk informasi lebih lanjut.
                                </div>
                            @else
                                <div class="alert alert-warning py-2 mb-0 small">
                                    <i class="bi bi-clock me-1"></i>Pengajuan sedang <strong>menunggu verifikasi</strong> oleh Komandan.
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('public.index') }}" class="text-muted small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

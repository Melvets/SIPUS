@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">

@if($user->isKomandanWakil())
    @include('dashboard.partials.stat', ['icon'=>'bi-clipboard2-pulse','color'=>'danger','label'=>'Pengajuan Pending','value'=>$stats['pengajuan_pending']])
    @include('dashboard.partials.stat', ['icon'=>'bi-calendar-check','color'=>'warning','label'=>'Kegiatan Direncanakan','value'=>$stats['kegiatan_pending']])
    @include('dashboard.partials.stat', ['icon'=>'bi-file-earmark-check','color'=>'info','label'=>'Dokumen Pending','value'=>$stats['dokumen_pending']])
    @include('dashboard.partials.stat', ['icon'=>'bi-cash','color'=>'success','label'=>'Dana Pending','value'=>$stats['dana_pending']])
    @include('dashboard.partials.stat', ['icon'=>'bi-people','color'=>'primary','label'=>'Anggota Aktif','value'=>$stats['total_anggota']])
    @include('dashboard.partials.stat', ['icon'=>'bi-calendar-event','color'=>'secondary','label'=>'Total Kegiatan','value'=>$stats['total_kegiatan']])

@elseif($user->isOperasional())
    @include('dashboard.partials.stat', ['icon'=>'bi-people','color'=>'primary','label'=>'Total Anggota','value'=>$stats['total_anggota']])
    @include('dashboard.partials.stat', ['icon'=>'bi-person-check','color'=>'success','label'=>'Anggota Aktif','value'=>$stats['anggota_aktif']])
    @include('dashboard.partials.stat', ['icon'=>'bi-journal-text','color'=>'info','label'=>'Total Pelatihan','value'=>$stats['total_pelatihan']])
    @include('dashboard.partials.stat', ['icon'=>'bi-clipboard2-pulse','color'=>'danger','label'=>'Total Delegasi','value'=>$stats['total_delegasi']])
    @include('dashboard.partials.stat', ['icon'=>'bi-check-circle','color'=>'warning','label'=>'Pengajuan Disetujui','value'=>$stats['pengajuan_disetujui']])

@elseif($user->isSekretaris())
    @include('dashboard.partials.stat', ['icon'=>'bi-envelope-arrow-down','color'=>'primary','label'=>'Surat Masuk','value'=>$stats['surat_masuk']])
    @include('dashboard.partials.stat', ['icon'=>'bi-envelope-arrow-up','color'=>'info','label'=>'Surat Keluar','value'=>$stats['surat_keluar']])
    @include('dashboard.partials.stat', ['icon'=>'bi-file-earmark-text','color'=>'secondary','label'=>'Total Dokumen','value'=>$stats['dokumen_total']])
    @include('dashboard.partials.stat', ['icon'=>'bi-file-earmark-check','color'=>'warning','label'=>'Dokumen Pending','value'=>$stats['dokumen_pending']])

@elseif($user->isBendahara())
    @include('dashboard.partials.stat', ['icon'=>'bi-arrow-down-circle','color'=>'success','label'=>'Total Dana Masuk','value'=>'Rp '.number_format($stats['total_masuk'],0,',','.')])
    @include('dashboard.partials.stat', ['icon'=>'bi-arrow-up-circle','color'=>'danger','label'=>'Total Dana Keluar','value'=>'Rp '.number_format($stats['total_keluar'],0,',','.')])
    @include('dashboard.partials.stat', ['icon'=>'bi-wallet2','color'=>'primary','label'=>'Saldo','value'=>'Rp '.number_format($stats['saldo'],0,',','.')])
    @include('dashboard.partials.stat', ['icon'=>'bi-clock','color'=>'warning','label'=>'Transaksi Pending','value'=>$stats['transaksi_pending']])

@elseif($user->isKegiatan())
    @include('dashboard.partials.stat', ['icon'=>'bi-calendar3','color'=>'primary','label'=>'Total Kegiatan','value'=>$stats['total_kegiatan']])
    @include('dashboard.partials.stat', ['icon'=>'bi-calendar-check','color'=>'success','label'=>'Disetujui','value'=>$stats['kegiatan_disetujui']])
    @include('dashboard.partials.stat', ['icon'=>'bi-calendar-event','color'=>'info','label'=>'Mendatang','value'=>$stats['kegiatan_mendatang']])
    @include('dashboard.partials.stat', ['icon'=>'bi-calendar-x','color'=>'secondary','label'=>'Selesai','value'=>$stats['kegiatan_selesai']])

@elseif($user->isLogistik())
    @include('dashboard.partials.stat', ['icon'=>'bi-box-seam','color'=>'primary','label'=>'Total Barang','value'=>$stats['total_barang']])
    @include('dashboard.partials.stat', ['icon'=>'bi-check-square','color'=>'success','label'=>'Kondisi Baik','value'=>$stats['barang_baik']])
    @include('dashboard.partials.stat', ['icon'=>'bi-exclamation-triangle','color'=>'warning','label'=>'Rusak','value'=>$stats['barang_rusak']])
    @include('dashboard.partials.stat', ['icon'=>'bi-hand-index-thumb','color'=>'danger','label'=>'Sedang Dipinjam','value'=>$stats['peminjaman_aktif']])
@endif

</div>

{{-- Agenda Mendatang --}}
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-calendar-event text-danger me-2"></i>Agenda Kegiatan Mendatang</h6>
    </div>
    <div class="card-body p-0">
        @if($kegiatanMendatang->isEmpty())
            <div class="text-muted text-center py-4">Tidak ada kegiatan mendatang.</div>
        @else
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kegiatan</th><th>Tanggal</th><th>Lokasi</th><th>Jenis</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kegiatanMendatang as $k)
                    <tr>
                        <td class="fw-semibold">{{ $k->nama_kegiatan }}</td>
                        <td>{{ $k->tanggal_mulai->format('d/m/Y') }}</td>
                        <td>{{ $k->lokasi ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $k->jenis === 'internal' ? 'primary' : 'warning text-dark' }}">
                                {{ ucfirst($k->jenis) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection

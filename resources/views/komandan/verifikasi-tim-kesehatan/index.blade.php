@extends('layouts.app')
@section('title','Verifikasi Tim Kesehatan')
@section('page-title','Verifikasi Tim Kesehatan')

@section('content')
<x-page-header title="Daftar Pengajuan Tim Kesehatan">
    <div class="d-flex gap-2">
        @foreach([''=>'Semua','menunggu_verifikasi'=>'Pending','disetujui'=>'Disetujui','ditolak'=>'Ditolak'] as $v=>$l)
        <a href="{{ route('verifikasi-tim-kesehatan.index', $v ? ['status'=>$v] : []) }}"
           class="btn btn-sm {{ $status===$v ? 'btn-danger' : 'btn-outline-secondary' }}">{{ $l }}</a>
        @endforeach
    </div>
</x-page-header>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th><th>Nama Acara</th><th>Pemohon</th><th>Tanggal Acara</th>
                        <th>Personil</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuan as $p)
                    <tr>
                        <td><code>{{ $p->kode_pengajuan }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $p->nama_acara }}</div>
                            <small class="text-muted">{{ $p->lokasi_acara }}</small>
                        </td>
                        <td>
                            {{ $p->nama_pemohon }}<br>
                            <small class="text-muted">{{ $p->no_hp_pemohon }}</small>
                        </td>
                        <td>{{ $p->tanggal_acara->format('d/m/Y') }}</td>
                        <td>{{ $p->jumlah_personil_dibutuhkan ?? '-' }}</td>
                        <td><span class="badge bg-{{ $p->status_badge }}">{{ $p->status_label }}</span></td>
                        <td>
                            @if($p->status === 'menunggu_verifikasi')
                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modal-{{ $p->id }}">
                                <i class="bi bi-pencil-square"></i> Verifikasi
                            </button>
                            @else
                            <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>

                    {{-- Modal verifikasi --}}
                    <div class="modal fade" id="modal-{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">Verifikasi: {{ $p->nama_acara }}</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST" action="{{ route('verifikasi-tim-kesehatan.update', $p->id) }}">
                                    @csrf @method('PATCH')
                                    <div class="modal-body">
                                        <table class="table table-sm table-borderless small">
                                            <tr><th>Pemohon</th><td>{{ $p->nama_pemohon }} ({{ $p->instansi_pemohon }})</td></tr>
                                            <tr><th>Tanggal</th><td>{{ $p->tanggal_acara->format('d/m/Y') }}</td></tr>
                                            <tr><th>Lokasi</th><td>{{ $p->lokasi_acara }}</td></tr>
                                            <tr><th>Estimasi Peserta</th><td>{{ $p->estimasi_peserta ?? '-' }}</td></tr>
                                            <tr><th>Personil</th><td>{{ $p->jumlah_personil_dibutuhkan ?? '-' }}</td></tr>
                                            @if($p->keterangan_tambahan)
                                            <tr><th>Keterangan</th><td>{{ $p->keterangan_tambahan }}</td></tr>
                                            @endif
                                        </table>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Keputusan <span class="text-danger">*</span></label>
                                            <div class="d-flex gap-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status" value="disetujui" id="set-{{ $p->id }}" required>
                                                    <label class="form-check-label text-success" for="set-{{ $p->id }}">✔ Setujui</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="status" value="ditolak" id="tol-{{ $p->id }}">
                                                    <label class="form-check-label text-danger" for="tol-{{ $p->id }}">✘ Tolak</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-2">
                                            <label class="form-label fw-semibold">Catatan</label>
                                            <textarea name="catatan_komandan" class="form-control" rows="2" placeholder="Alasan penolakan / catatan..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Simpan Keputusan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada pengajuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengajuan->hasPages())
    <div class="card-footer">{{ $pengajuan->links() }}</div>
    @endif
</div>
@endsection

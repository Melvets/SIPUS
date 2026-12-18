<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\PengajuanTimKesehatan;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /** GET / — Landing Page */
    public function index()
    {
        // Kalender: kegiatan yang sudah disetujui
        $kegiatan = Kegiatan::where('status', 'disetujui')
            ->orderBy('tanggal_mulai')
            ->get();

        return view('public.index', compact('kegiatan'));
    }

    /** POST /pengajuan-tim-kesehatan */
    public function storePengajuan(Request $request)
    {
        // Jika lokasi_acara kosong, ambil dari keterangan_tambahan_full
        if (!$request->filled('lokasi_acara') && $request->filled('keterangan_tambahan_full')) {
            $request->merge([
                'lokasi_acara'        => $request->input('keterangan_tambahan_full'),
                'keterangan_tambahan' => $request->input('keterangan_tambahan_full'),
            ]);
        }

        $data = $request->validate([
            'nama_acara'                 => 'required|string|max:255',
            'nama_pemohon'               => 'required|string|max:255',
            'instansi_pemohon'           => 'nullable|string|max:255',
            'no_hp_pemohon'              => 'required|string|max:50',
            'tanggal_acara'              => 'required|date|after_or_equal:today',
            'lokasi_acara'               => 'required|string|max:500',
            'estimasi_peserta'           => 'nullable|integer|min:1',
            'jumlah_personil_dibutuhkan' => 'nullable|integer|min:1',
            'keterangan_tambahan'        => 'nullable|string|max:1000',
        ]);

        $data['kode_pengajuan'] = PengajuanTimKesehatan::generateKode();
        $data['status']         = 'menunggu_verifikasi';

        $pengajuan = PengajuanTimKesehatan::create($data);

        return redirect()->route('public.index')
            ->with('success', 'Pengajuan berhasil dikirim!')
            ->with('kode_pengajuan', $pengajuan->kode_pengajuan);
    }

    /** GET /berita — Halaman Berita Acara & Dokumentasi */
    public function berita()
    {
        // Ambil kegiatan yang sudah selesai sebagai berita acara
        $berita = Kegiatan::where('status', 'disetujui')
            ->whereNotNull('deskripsi')
            ->orderByDesc('tanggal_mulai')
            ->paginate(9);

        return view('public.berita', compact('berita'));
    }

    /** GET /cek-pengajuan */
    public function cekStatus(Request $request)
    {
        $kode      = $request->query('kode');
        $pengajuan = null;

        if ($kode) {
            $pengajuan = PengajuanTimKesehatan::where('kode_pengajuan', strtoupper(trim($kode)))->first();
        }

        return view('public.cek-pengajuan', compact('pengajuan', 'kode'));
    }
}

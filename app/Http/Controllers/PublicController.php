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

        // Berita: 3 kegiatan terbaru yang sudah selesai & ada deskripsi
        $beritaTerbaru = Kegiatan::where('status', 'selesai')
            ->whereNotNull('deskripsi')
            ->orderByDesc('tanggal_mulai')
            ->limit(3)
            ->get();

        return view('public.index', compact('kegiatan', 'beritaTerbaru'));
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
        $semuaBerita = Kegiatan::whereIn('status', ['selesai', 'disetujui'])
            ->whereNotNull('deskripsi')
            ->orderByDesc('tanggal_mulai')
            ->get();

        // Tentukan kategori dari nama kegiatan
        $resolveKategori = function (string $nama): string {
            $n = strtolower($nama);
            if (str_contains($n, 'donor'))                                                                                             return 'Donor Darah';
            if (str_contains($n, 'latih') || str_contains($n, 'didik') || str_contains($n, 'pelatihan') || str_contains($n, 'pendidikan') || str_contains($n, 'diklat')) return 'Pelatihan dan Pendidikan';
            if (str_contains($n, 'tim kesehatan') || str_contains($n, 'medis') || str_contains($n, 'siaga') || str_contains($n, 'kesehatan'))                            return 'Tim Kesehatan';
            return 'Program Kerja';
        };

        // Semua artikel dalam satu JSON — featured ditentukan JS secara dinamis
        $articlesJson = $semuaBerita->map(function ($k) use ($resolveKategori) {
            return [
                'id'           => $k->id,
                'title'        => $k->nama_kegiatan,
                'excerpt'      => \Illuminate\Support\Str::limit($k->deskripsi, 160),
                'body'         => $k->deskripsi,
                'lokasi'       => $k->lokasi ?? '—',
                'date'         => \Carbon\Carbon::parse($k->tanggal_mulai)->translatedFormat('d M Y'),
                'date_long'    => \Carbon\Carbon::parse($k->tanggal_mulai)->translatedFormat('l, d F Y'),
                'tanggal_sort' => $k->tanggal_mulai->format('Y-m-d'),
                'kategori'     => $resolveKategori($k->nama_kegiatan),
                'title_lower'  => strtolower($k->nama_kegiatan),
                'lokasi_lower' => strtolower($k->lokasi ?? ''),
                'img'          => 'figma-images/node-331.png',
            ];
        })->values()->toArray();

        return view('public.berita', compact('articlesJson'));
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

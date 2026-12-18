<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\BarangAset;
use App\Models\DokumenKegiatan;
use App\Models\Kegiatan;
use App\Models\PeminjamanBarang;
use App\Models\PengajuanTimKesehatan;
use App\Models\Surat;
use App\Models\TransaksiDana;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user  = Auth::user();
        $stats = [];

        switch ($user->role) {
            case 'komandan_wakil':
                $stats = [
                    'pengajuan_pending'   => PengajuanTimKesehatan::where('status', 'menunggu_verifikasi')->count(),
                    'kegiatan_pending'    => Kegiatan::where('status', 'direncanakan')->count(),
                    'dokumen_pending'     => DokumenKegiatan::where('status', 'menunggu')->count(),
                    'dana_pending'        => TransaksiDana::where('status', 'menunggu')->count(),
                    'total_anggota'       => Anggota::where('status', 'aktif')->count(),
                    'total_kegiatan'      => Kegiatan::count(),
                ];
                break;

            case 'operasional':
                $stats = [
                    'total_anggota'       => Anggota::count(),
                    'anggota_aktif'       => Anggota::where('status', 'aktif')->count(),
                    'total_pelatihan'     => \App\Models\Pelatihan::count(),
                    'total_delegasi'      => \App\Models\DelegasiKesehatan::count(),
                    'pengajuan_disetujui' => PengajuanTimKesehatan::where('status', 'disetujui')->count(),
                ];
                break;

            case 'sekretaris':
                $stats = [
                    'surat_masuk'     => Surat::where('jenis', 'masuk')->count(),
                    'surat_keluar'    => Surat::where('jenis', 'keluar')->count(),
                    'dokumen_total'   => DokumenKegiatan::count(),
                    'dokumen_pending' => DokumenKegiatan::where('status', 'menunggu')->count(),
                ];
                break;

            case 'bendahara':
                $masuk  = TransaksiDana::where('jenis', 'masuk')->sum('jumlah');
                $keluar = TransaksiDana::where('jenis', 'keluar')->sum('jumlah');
                $stats  = [
                    'total_masuk'       => $masuk,
                    'total_keluar'      => $keluar,
                    'saldo'             => $masuk - $keluar,
                    'transaksi_pending' => TransaksiDana::where('status', 'menunggu')->count(),
                ];
                break;

            case 'kegiatan':
                $stats = [
                    'total_kegiatan'      => Kegiatan::count(),
                    'kegiatan_disetujui'  => Kegiatan::where('status', 'disetujui')->count(),
                    'kegiatan_mendatang'  => Kegiatan::where('status', 'disetujui')
                        ->where('tanggal_mulai', '>=', now())->count(),
                    'kegiatan_selesai'    => Kegiatan::where('status', 'selesai')->count(),
                ];
                break;

            case 'logistik':
                $stats = [
                    'total_barang'      => BarangAset::count(),
                    'barang_baik'       => BarangAset::where('kondisi', 'baik')->count(),
                    'barang_rusak'      => BarangAset::whereIn('kondisi', ['rusak_ringan', 'rusak_berat'])->count(),
                    'peminjaman_aktif'  => PeminjamanBarang::where('status', 'dipinjam')->count(),
                ];
                break;
        }

        // Kegiatan mendatang untuk semua role
        $kegiatanMendatang = Kegiatan::where('status', 'disetujui')
            ->where('tanggal_mulai', '>=', now())
            ->orderBy('tanggal_mulai')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('user', 'stats', 'kegiatanMendatang'));
    }
}

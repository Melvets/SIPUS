<?php

namespace App\Http\Controllers\Komandan;

use App\Http\Controllers\Controller;
use App\Models\DokumenKegiatan;
use App\Models\Kegiatan;
use App\Models\TransaksiDana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValidasiController extends Controller
{
    /** PATCH /validasi/kegiatan/{id} */
    public function kegiatan(Request $request, int $id)
    {
        $data = $request->validate([
            'status'  => 'required|in:disetujui,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update([
            'status'  => $data['status'],
            'catatan' => $data['catatan'],
        ]);

        return back()->with('success', 'Status kegiatan berhasil diperbarui.');
    }

    /** PATCH /validasi/dokumen/{id} */
    public function dokumen(Request $request, int $id)
    {
        $data = $request->validate([
            'status'           => 'required|in:disetujui,revisi,ditolak',
            'catatan_komandan' => 'nullable|string|max:500',
        ]);

        $dokumen = DokumenKegiatan::findOrFail($id);
        $dokumen->update([
            'status'           => $data['status'],
            'catatan_komandan' => $data['catatan_komandan'],
            'divalidasi_oleh'  => Auth::id(),
            'divalidasi_at'    => now(),
        ]);

        return back()->with('success', 'Dokumen berhasil divalidasi.');
    }

    /** PATCH /validasi/dana/{id} */
    public function dana(Request $request, int $id)
    {
        $data = $request->validate([
            'status'  => 'required|in:divalidasi,ditolak',
            'catatan' => 'nullable|string|max:500',
        ]);

        $transaksi = TransaksiDana::findOrFail($id);
        $transaksi->update([
            'status'          => $data['status'],
            'catatan'         => $data['catatan'],
            'divalidasi_oleh' => Auth::id(),
            'divalidasi_at'   => now(),
        ]);

        return back()->with('success', 'Transaksi dana berhasil divalidasi.');
    }
}

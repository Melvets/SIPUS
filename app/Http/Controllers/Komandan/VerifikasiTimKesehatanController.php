<?php

namespace App\Http\Controllers\Komandan;

use App\Http\Controllers\Controller;
use App\Models\PengajuanTimKesehatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiTimKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $status    = $request->query('status', '');
        $query     = PengajuanTimKesehatan::latest();

        if ($status) {
            $query->where('status', $status);
        }

        $pengajuan = $query->paginate(15)->withQueryString();

        return view('komandan.verifikasi-tim-kesehatan.index', compact('pengajuan', 'status'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'status'            => 'required|in:disetujui,ditolak',
            'catatan_komandan'  => 'nullable|string|max:1000',
        ]);

        $pengajuan = PengajuanTimKesehatan::findOrFail($id);
        $pengajuan->update([
            'status'            => $data['status'],
            'catatan_komandan'  => $data['catatan_komandan'],
            'diverifikasi_oleh' => Auth::id(),
            'diverifikasi_at'   => now(),
        ]);

        $label = $data['status'] === 'disetujui' ? 'disetujui' : 'ditolak';
        return back()->with('success', "Pengajuan berhasil {$label}.");
    }
}

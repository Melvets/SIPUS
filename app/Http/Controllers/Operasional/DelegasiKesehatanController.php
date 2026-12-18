<?php

namespace App\Http\Controllers\Operasional;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\DelegasiKesehatan;
use App\Models\Kegiatan;
use App\Models\PengajuanTimKesehatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DelegasiKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $delegasi = DelegasiKesehatan::with(['anggota', 'kegiatan', 'pengajuan'])
            ->latest()->paginate(20)->withQueryString();
        return view('operasional.delegasi.index', compact('delegasi'));
    }

    public function create()
    {
        $anggota  = Anggota::where('status', 'aktif')->orWhere('status', 'pengurus')->orderBy('nama')->get();
        $kegiatan = Kegiatan::where('status', 'disetujui')->orderBy('tanggal_mulai')->get();
        $pengajuan = PengajuanTimKesehatan::where('status', 'disetujui')->orderBy('tanggal_acara')->get();
        return view('operasional.delegasi.create', compact('anggota', 'kegiatan', 'pengajuan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id'   => 'required|exists:anggota,id',
            'kegiatan_id'  => 'nullable|exists:kegiatan,id',
            'pengajuan_id' => 'nullable|exists:pengajuan_tim_kesehatan,id',
            'peran'        => 'nullable|string|max:100',
            'catatan'      => 'nullable|string|max:500',
        ]);

        $data['status']     = 'ditugaskan';
        $data['dibuat_oleh'] = Auth::id();

        DelegasiKesehatan::create($data);
        return redirect()->route('delegasi-kesehatan.index')->with('success', 'Penugasan berhasil ditambahkan.');
    }

    public function show(DelegasiKesehatan $delegasiKesehatan)
    {
        $delegasiKesehatan->load(['anggota', 'kegiatan', 'pengajuan']);
        return view('operasional.delegasi.show', compact('delegasiKesehatan'));
    }

    public function edit(DelegasiKesehatan $delegasiKesehatan)
    {
        $anggota  = Anggota::where('status', 'aktif')->orWhere('status', 'pengurus')->orderBy('nama')->get();
        $kegiatan = Kegiatan::where('status', 'disetujui')->orderBy('tanggal_mulai')->get();
        $pengajuan = PengajuanTimKesehatan::where('status', 'disetujui')->orderBy('tanggal_acara')->get();
        return view('operasional.delegasi.edit', compact('delegasiKesehatan', 'anggota', 'kegiatan', 'pengajuan'));
    }

    public function update(Request $request, DelegasiKesehatan $delegasiKesehatan)
    {
        $data = $request->validate([
            'anggota_id'   => 'required|exists:anggota,id',
            'kegiatan_id'  => 'nullable|exists:kegiatan,id',
            'pengajuan_id' => 'nullable|exists:pengajuan_tim_kesehatan,id',
            'peran'        => 'nullable|string|max:100',
            'status'       => 'required|in:ditugaskan,selesai,dibatalkan',
            'catatan'      => 'nullable|string|max:500',
        ]);

        $delegasiKesehatan->update($data);
        return redirect()->route('delegasi-kesehatan.index')->with('success', 'Penugasan berhasil diperbarui.');
    }

    public function destroy(DelegasiKesehatan $delegasiKesehatan)
    {
        $delegasiKesehatan->delete();
        return redirect()->route('delegasi-kesehatan.index')->with('success', 'Penugasan berhasil dihapus.');
    }
}

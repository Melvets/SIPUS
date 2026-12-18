<?php

namespace App\Http\Controllers\Kegiatan;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KegiatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $bulan  = $request->query('bulan', '');
        $tahun  = $request->query('tahun', date('Y'));
        $status = $request->query('status', '');

        $query = Kegiatan::query();
        if ($search) { $query->where('nama_kegiatan', 'like', "%{$search}%"); }
        if ($bulan)  { $query->where('bulan', $bulan); }
        if ($tahun)  { $query->where('tahun', $tahun); }
        if ($status) { $query->where('status', $status); }

        $kegiatan = $query->orderBy('tanggal_mulai')->paginate(20)->withQueryString();
        return view('kegiatan.index', compact('kegiatan', 'search', 'bulan', 'tahun', 'status'));
    }

    public function create()
    {
        return view('kegiatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kegiatan'   => 'required|string|max:200',
            'deskripsi'       => 'nullable|string',
            'lokasi'          => 'nullable|string|max:200',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jenis'           => 'required|in:internal,eksternal',
            'catatan'         => 'nullable|string|max:500',
        ]);

        $data['bulan']      = date('m', strtotime($data['tanggal_mulai']));
        $data['tahun']      = date('Y', strtotime($data['tanggal_mulai']));
        $data['status']     = 'direncanakan';
        $data['dibuat_oleh'] = Auth::id();

        Kegiatan::create($data);
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function show(Kegiatan $kegiatan)
    {
        $kegiatan->load(['dokumen', 'delegasi.anggota', 'transaksiDana']);
        return view('kegiatan.show', compact('kegiatan'));
    }

    public function edit(Kegiatan $kegiatan)
    {
        return view('kegiatan.edit', compact('kegiatan'));
    }

    public function update(Request $request, Kegiatan $kegiatan)
    {
        $data = $request->validate([
            'nama_kegiatan'   => 'required|string|max:200',
            'deskripsi'       => 'nullable|string',
            'lokasi'          => 'nullable|string|max:200',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jenis'           => 'required|in:internal,eksternal',
            'catatan'         => 'nullable|string|max:500',
        ]);

        $data['bulan'] = date('m', strtotime($data['tanggal_mulai']));
        $data['tahun'] = date('Y', strtotime($data['tanggal_mulai']));

        $kegiatan->update($data);
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan)
    {
        $kegiatan->delete();
        return redirect()->route('kegiatan.index')->with('success', 'Kegiatan berhasil dihapus.');
    }
}

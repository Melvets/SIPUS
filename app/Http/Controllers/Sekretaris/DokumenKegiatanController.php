<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\DokumenKegiatan;
use App\Models\Kegiatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenKegiatanController extends Controller
{
    public function index(Request $request)
    {
        $jenis  = $request->query('jenis', '');
        $status = $request->query('status', '');

        $query = DokumenKegiatan::with('kegiatan');
        if ($jenis)  { $query->where('jenis', $jenis); }
        if ($status) { $query->where('status', $status); }

        $dokumen = $query->latest()->paginate(20)->withQueryString();
        return view('sekretaris.dokumen.index', compact('dokumen', 'jenis', 'status'));
    }

    public function create()
    {
        $kegiatan = Kegiatan::orderBy('nama_kegiatan')->get();
        return view('sekretaris.dokumen.create', compact('kegiatan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kegiatan_id' => 'nullable|exists:kegiatan,id',
            'judul'       => 'required|string|max:255',
            'jenis'       => 'required|in:proposal,lpj,lainnya',
            'berkas'      => 'required|file|mimes:pdf|max:20480',
        ]);

        $data['berkas']     = $request->file('berkas')->store('dokumen-kegiatan', 'public');
        $data['status']     = 'menunggu';
        $data['dibuat_oleh'] = Auth::id();

        DokumenKegiatan::create($data);
        return redirect()->route('dokumen-kegiatan.index')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function show(DokumenKegiatan $dokumenKegiatan)
    {
        $dokumenKegiatan->load(['kegiatan', 'divalidasiOleh']);
        return view('sekretaris.dokumen.show', compact('dokumenKegiatan'));
    }

    public function edit(DokumenKegiatan $dokumenKegiatan)
    {
        $kegiatan = Kegiatan::orderBy('nama_kegiatan')->get();
        return view('sekretaris.dokumen.edit', compact('dokumenKegiatan', 'kegiatan'));
    }

    public function update(Request $request, DokumenKegiatan $dokumenKegiatan)
    {
        $data = $request->validate([
            'kegiatan_id' => 'nullable|exists:kegiatan,id',
            'judul'       => 'required|string|max:255',
            'jenis'       => 'required|in:proposal,lpj,lainnya',
            'berkas'      => 'nullable|file|mimes:pdf|max:20480',
        ]);

        if ($request->hasFile('berkas')) {
            Storage::disk('public')->delete($dokumenKegiatan->berkas);
            $data['berkas'] = $request->file('berkas')->store('dokumen-kegiatan', 'public');
        }

        $dokumenKegiatan->update($data);
        return redirect()->route('dokumen-kegiatan.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(DokumenKegiatan $dokumenKegiatan)
    {
        Storage::disk('public')->delete($dokumenKegiatan->berkas);
        $dokumenKegiatan->delete();
        return redirect()->route('dokumen-kegiatan.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}

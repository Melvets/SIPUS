<?php

namespace App\Http\Controllers\Sekretaris;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $jenis  = $request->query('jenis', '');

        $query = Surat::query();
        if ($search) {
            $query->where('perihal', 'like', "%{$search}%")
                  ->orWhere('nomor_surat', 'like', "%{$search}%");
        }
        if ($jenis) {
            $query->where('jenis', $jenis);
        }

        $surat = $query->latest('tanggal_surat')->paginate(20)->withQueryString();
        return view('sekretaris.surat.index', compact('surat', 'search', 'jenis'));
    }

    public function create()
    {
        return view('sekretaris.surat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat'    => 'required|string|max:100|unique:surat',
            'perihal'        => 'required|string|max:255',
            'jenis'          => 'required|in:masuk,keluar',
            'tanggal_surat'  => 'required|date',
            'pengirim'       => 'nullable|string|max:200',
            'tujuan'         => 'nullable|string|max:200',
            'berkas'         => 'nullable|file|mimes:pdf|max:10240',
            'keterangan'     => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('berkas')) {
            $data['berkas'] = $request->file('berkas')->store('surat', 'public');
        }

        $data['dibuat_oleh'] = Auth::id();
        Surat::create($data);

        return redirect()->route('surat.index')->with('success', 'Surat berhasil diarsipkan.');
    }

    public function show(Surat $surat)
    {
        return view('sekretaris.surat.show', compact('surat'));
    }

    public function edit(Surat $surat)
    {
        return view('sekretaris.surat.edit', compact('surat'));
    }

    public function update(Request $request, Surat $surat)
    {
        $data = $request->validate([
            'nomor_surat'   => 'required|string|max:100|unique:surat,nomor_surat,' . $surat->id,
            'perihal'       => 'required|string|max:255',
            'jenis'         => 'required|in:masuk,keluar',
            'tanggal_surat' => 'required|date',
            'pengirim'      => 'nullable|string|max:200',
            'tujuan'        => 'nullable|string|max:200',
            'berkas'        => 'nullable|file|mimes:pdf|max:10240',
            'keterangan'    => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('berkas')) {
            if ($surat->berkas) {
                Storage::disk('public')->delete($surat->berkas);
            }
            $data['berkas'] = $request->file('berkas')->store('surat', 'public');
        }

        $surat->update($data);
        return redirect()->route('surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function destroy(Surat $surat)
    {
        if ($surat->berkas) {
            Storage::disk('public')->delete($surat->berkas);
        }
        $surat->delete();
        return redirect()->route('surat.index')->with('success', 'Surat berhasil dihapus.');
    }
}

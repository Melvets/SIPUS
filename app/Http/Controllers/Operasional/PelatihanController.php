<?php

namespace App\Http\Controllers\Operasional;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Pelatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelatihanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $jenis  = $request->query('jenis', '');

        $query = Pelatihan::with('anggota');
        if ($search) {
            $query->where('nama_pelatihan', 'like', "%{$search}%")
                  ->orWhereHas('anggota', fn($q) => $q->where('nama', 'like', "%{$search}%"));
        }
        if ($jenis) {
            $query->where('jenis', $jenis);
        }

        $pelatihan = $query->latest('tanggal_mulai')->paginate(20)->withQueryString();
        return view('operasional.pelatihan.index', compact('pelatihan', 'search', 'jenis'));
    }

    public function create()
    {
        $anggota = Anggota::orderBy('nama')->get();
        return view('operasional.pelatihan.create', compact('anggota'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id'      => 'required|exists:anggota,id',
            'nama_pelatihan'  => 'required|string|max:200',
            'jenis'           => 'required|in:diklap,diklat,spesialisasi,lainnya',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'penyelenggara'   => 'nullable|string|max:200',
            'lokasi'          => 'nullable|string|max:200',
            'sertifikat'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('sertifikat')) {
            $data['sertifikat'] = $request->file('sertifikat')->store('pelatihan/sertifikat', 'public');
        }

        Pelatihan::create($data);
        return redirect()->route('pelatihan.index')->with('success', 'Riwayat pelatihan berhasil ditambahkan.');
    }

    public function show(Pelatihan $pelatihan)
    {
        $pelatihan->load('anggota');
        return view('operasional.pelatihan.show', compact('pelatihan'));
    }

    public function edit(Pelatihan $pelatihan)
    {
        $anggota = Anggota::orderBy('nama')->get();
        return view('operasional.pelatihan.edit', compact('pelatihan', 'anggota'));
    }

    public function update(Request $request, Pelatihan $pelatihan)
    {
        $data = $request->validate([
            'anggota_id'      => 'required|exists:anggota,id',
            'nama_pelatihan'  => 'required|string|max:200',
            'jenis'           => 'required|in:diklap,diklat,spesialisasi,lainnya',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'penyelenggara'   => 'nullable|string|max:200',
            'lokasi'          => 'nullable|string|max:200',
            'sertifikat'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'keterangan'      => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('sertifikat')) {
            if ($pelatihan->sertifikat) {
                Storage::disk('public')->delete($pelatihan->sertifikat);
            }
            $data['sertifikat'] = $request->file('sertifikat')->store('pelatihan/sertifikat', 'public');
        }

        $pelatihan->update($data);
        return redirect()->route('pelatihan.index')->with('success', 'Riwayat pelatihan berhasil diperbarui.');
    }

    public function destroy(Pelatihan $pelatihan)
    {
        if ($pelatihan->sertifikat) {
            Storage::disk('public')->delete($pelatihan->sertifikat);
        }
        $pelatihan->delete();
        return redirect()->route('pelatihan.index')->with('success', 'Riwayat pelatihan berhasil dihapus.');
    }
}

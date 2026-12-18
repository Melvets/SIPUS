<?php

namespace App\Http\Controllers\Operasional;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $status = $request->query('status', '');

        $query = Anggota::query();
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nim', 'like', "%{$search}%");
            });
        }
        if ($status) {
            $query->where('status', $status);
        }

        $anggota = $query->orderBy('nama')->paginate(20)->withQueryString();
        return view('operasional.anggota.index', compact('anggota', 'search', 'status'));
    }

    public function create()
    {
        return view('operasional.anggota.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim'           => 'required|string|max:20|unique:anggota',
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'angkatan'      => 'required|string|max:4',
            'no_hp'         => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:100',
            'alamat'        => 'nullable|string|max:255',
            'status'        => 'required|in:aktif,tidak_aktif,pengurus',
            'jabatan'       => 'nullable|string|max:100',
            'foto'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('anggota/foto', 'public');
        }

        Anggota::create($data);
        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function show(Anggota $anggota)
    {
        $anggota->load(['pelatihan', 'delegasi.kegiatan']);
        return view('operasional.anggota.show', compact('anggota'));
    }

    public function edit(Anggota $anggota)
    {
        return view('operasional.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $data = $request->validate([
            'nim'           => 'required|string|max:20|unique:anggota,nim,' . $anggota->id,
            'nama'          => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'angkatan'      => 'required|string|max:4',
            'no_hp'         => 'nullable|string|max:20',
            'email'         => 'nullable|email|max:100',
            'alamat'        => 'nullable|string|max:255',
            'status'        => 'required|in:aktif,tidak_aktif,pengurus',
            'jabatan'       => 'nullable|string|max:100',
            'foto'          => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }
            $data['foto'] = $request->file('foto')->store('anggota/foto', 'public');
        }

        $anggota->update($data);
        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        if ($anggota->foto) {
            Storage::disk('public')->delete($anggota->foto);
        }
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus.');
    }
}

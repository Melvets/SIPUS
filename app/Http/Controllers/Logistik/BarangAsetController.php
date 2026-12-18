<?php

namespace App\Http\Controllers\Logistik;

use App\Http\Controllers\Controller;
use App\Models\BarangAset;
use Illuminate\Http\Request;

class BarangAsetController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->query('search', '');
        $kondisi = $request->query('kondisi', '');

        $query = BarangAset::query();
        if ($search)  { $query->where('nama_barang', 'like', "%{$search}%")->orWhere('kode_barang', 'like', "%{$search}%"); }
        if ($kondisi) { $query->where('kondisi', $kondisi); }

        $barang = $query->orderBy('nama_barang')->paginate(20)->withQueryString();
        return view('logistik.barang-aset.index', compact('barang', 'search', 'kondisi'));
    }

    public function create()
    {
        return view('logistik.barang-aset.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_barang'        => 'required|string|max:50|unique:barang_aset',
            'nama_barang'        => 'required|string|max:200',
            'kategori'           => 'nullable|string|max:100',
            'stok'               => 'required|integer|min:0',
            'satuan'             => 'required|string|max:50',
            'kondisi'            => 'required|in:baik,rusak_ringan,rusak_berat,tidak_layak',
            'lokasi_penyimpanan' => 'nullable|string|max:200',
            'keterangan'         => 'nullable|string|max:500',
        ]);

        BarangAset::create($data);
        return redirect()->route('barang-aset.index')->with('success', 'Barang/aset berhasil ditambahkan.');
    }

    public function show(BarangAset $barangAset)
    {
        $barangAset->load(['transaksi', 'peminjaman']);
        return view('logistik.barang-aset.show', compact('barangAset'));
    }

    public function edit(BarangAset $barangAset)
    {
        return view('logistik.barang-aset.edit', compact('barangAset'));
    }

    public function update(Request $request, BarangAset $barangAset)
    {
        $data = $request->validate([
            'kode_barang'        => 'required|string|max:50|unique:barang_aset,kode_barang,' . $barangAset->id,
            'nama_barang'        => 'required|string|max:200',
            'kategori'           => 'nullable|string|max:100',
            'stok'               => 'required|integer|min:0',
            'satuan'             => 'required|string|max:50',
            'kondisi'            => 'required|in:baik,rusak_ringan,rusak_berat,tidak_layak',
            'lokasi_penyimpanan' => 'nullable|string|max:200',
            'keterangan'         => 'nullable|string|max:500',
        ]);

        $barangAset->update($data);
        return redirect()->route('barang-aset.index')->with('success', 'Barang/aset berhasil diperbarui.');
    }

    public function destroy(BarangAset $barangAset)
    {
        $barangAset->delete();
        return redirect()->route('barang-aset.index')->with('success', 'Barang/aset berhasil dihapus.');
    }
}

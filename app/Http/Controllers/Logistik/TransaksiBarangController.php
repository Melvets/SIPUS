<?php

namespace App\Http\Controllers\Logistik;

use App\Http\Controllers\Controller;
use App\Models\BarangAset;
use App\Models\TransaksiBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransaksiBarangController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->query('jenis', '');
        $query = TransaksiBarang::with('barang');
        if ($jenis) { $query->where('jenis', $jenis); }
        $transaksi = $query->latest('tanggal')->paginate(20)->withQueryString();
        return view('logistik.transaksi-barang.index', compact('transaksi', 'jenis'));
    }

    public function create()
    {
        $barang = BarangAset::orderBy('nama_barang')->get();
        return view('logistik.transaksi-barang.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_aset_id' => 'required|exists:barang_aset,id',
            'jenis'          => 'required|in:masuk,keluar',
            'jumlah'         => 'required|integer|min:1',
            'tanggal'        => 'required|date',
            'keterangan'     => 'nullable|string|max:255',
        ]);

        $data['dibuat_oleh'] = Auth::id();

        DB::transaction(function () use ($data) {
            TransaksiBarang::create($data);
            $barang = BarangAset::findOrFail($data['barang_aset_id']);
            if ($data['jenis'] === 'masuk') {
                $barang->increment('stok', $data['jumlah']);
            } else {
                if ($barang->stok < $data['jumlah']) {
                    throw new \Exception('Stok tidak mencukupi.');
                }
                $barang->decrement('stok', $data['jumlah']);
            }
        });

        return redirect()->route('transaksi-barang.index')->with('success', 'Transaksi barang berhasil dicatat.');
    }

    public function show(TransaksiBarang $transaksiBarang)
    {
        $transaksiBarang->load('barang');
        return view('logistik.transaksi-barang.show', compact('transaksiBarang'));
    }

    public function edit(TransaksiBarang $transaksiBarang)
    {
        $barang = BarangAset::orderBy('nama_barang')->get();
        return view('logistik.transaksi-barang.edit', compact('transaksiBarang', 'barang'));
    }

    public function update(Request $request, TransaksiBarang $transaksiBarang)
    {
        $data = $request->validate([
            'keterangan' => 'nullable|string|max:255',
        ]);
        $transaksiBarang->update($data);
        return redirect()->route('transaksi-barang.index')->with('success', 'Keterangan transaksi diperbarui.');
    }

    public function destroy(TransaksiBarang $transaksiBarang)
    {
        // Balikkan stok saat hapus
        DB::transaction(function () use ($transaksiBarang) {
            $barang = BarangAset::findOrFail($transaksiBarang->barang_aset_id);
            if ($transaksiBarang->jenis === 'masuk') {
                $barang->decrement('stok', $transaksiBarang->jumlah);
            } else {
                $barang->increment('stok', $transaksiBarang->jumlah);
            }
            $transaksiBarang->delete();
        });

        return redirect()->route('transaksi-barang.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}

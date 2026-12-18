<?php

namespace App\Http\Controllers\Logistik;

use App\Http\Controllers\Controller;
use App\Models\BarangAset;
use App\Models\PeminjamanBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanBarangController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', '');
        $query  = PeminjamanBarang::with('barang');
        if ($status) { $query->where('status', $status); }
        $peminjaman = $query->latest('tanggal_pinjam')->paginate(20)->withQueryString();
        return view('logistik.peminjaman.index', compact('peminjaman', 'status'));
    }

    public function create()
    {
        $barang = BarangAset::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('logistik.peminjaman.create', compact('barang'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_peminjam'            => 'required|string|max:150',
            'no_hp_peminjam'           => 'nullable|string|max:20',
            'barang_aset_id'           => 'required|exists:barang_aset,id',
            'jumlah'                   => 'required|integer|min:1',
            'tanggal_pinjam'           => 'required|date',
            'tanggal_kembali_rencana'  => 'nullable|date|after_or_equal:tanggal_pinjam',
            'keterangan'               => 'nullable|string|max:500',
        ]);

        $barang = BarangAset::findOrFail($data['barang_aset_id']);
        if ($barang->stok < $data['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $barang->stok])->withInput();
        }

        $data['kode_peminjaman'] = PeminjamanBarang::generateKode();
        $data['status']          = 'dipinjam';
        $data['dibuat_oleh']     = Auth::id();

        PeminjamanBarang::create($data);
        $barang->decrement('stok', $data['jumlah']);

        return redirect()->route('peminjaman-barang.index')->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(PeminjamanBarang $peminjamanBarang)
    {
        $peminjamanBarang->load('barang');
        return view('logistik.peminjaman.show', compact('peminjamanBarang'));
    }

    public function edit(PeminjamanBarang $peminjamanBarang)
    {
        $barang = BarangAset::orderBy('nama_barang')->get();
        return view('logistik.peminjaman.edit', compact('peminjamanBarang', 'barang'));
    }

    public function update(Request $request, PeminjamanBarang $peminjamanBarang)
    {
        $data = $request->validate([
            'status'                  => 'required|in:dipinjam,dikembalikan,terlambat',
            'tanggal_kembali_aktual'  => 'nullable|date',
            'kondisi_kembali'         => 'nullable|in:baik,rusak_ringan,rusak_berat',
            'keterangan'              => 'nullable|string|max:500',
        ]);

        // Kembalikan stok jika status dikembalikan
        if ($data['status'] === 'dikembalikan' && $peminjamanBarang->status !== 'dikembalikan') {
            $peminjamanBarang->barang->increment('stok', $peminjamanBarang->jumlah);
            if (empty($data['tanggal_kembali_aktual'])) {
                $data['tanggal_kembali_aktual'] = now()->toDateString();
            }
        }

        $peminjamanBarang->update($data);
        return redirect()->route('peminjaman-barang.index')->with('success', 'Status peminjaman diperbarui.');
    }

    public function destroy(PeminjamanBarang $peminjamanBarang)
    {
        if ($peminjamanBarang->status === 'dipinjam') {
            $peminjamanBarang->barang->increment('stok', $peminjamanBarang->jumlah);
        }
        $peminjamanBarang->delete();
        return redirect()->route('peminjaman-barang.index')->with('success', 'Catatan peminjaman dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\TransaksiDana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransaksiDanaController extends Controller
{
    public function index(Request $request)
    {
        $jenis  = $request->query('jenis', '');
        $bulan  = $request->query('bulan', '');
        $tahun  = $request->query('tahun', date('Y'));

        $query = TransaksiDana::with('kegiatan');
        if ($jenis) { $query->where('jenis', $jenis); }
        if ($bulan) { $query->whereMonth('tanggal', $bulan); }
        if ($tahun) { $query->whereYear('tanggal', $tahun); }

        $transaksi = $query->latest('tanggal')->paginate(20)->withQueryString();

        $totalMasuk  = (clone $query)->where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar = (clone $query)->where('jenis', 'keluar')->sum('jumlah');

        return view('bendahara.transaksi.index', compact('transaksi', 'jenis', 'bulan', 'tahun', 'totalMasuk', 'totalKeluar'));
    }

    public function create()
    {
        $kegiatan = Kegiatan::orderBy('nama_kegiatan')->get();
        return view('bendahara.transaksi.create', compact('kegiatan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'      => 'required|date',
            'keterangan'   => 'required|string|max:255',
            'jenis'        => 'required|in:masuk,keluar',
            'jumlah'       => 'required|numeric|min:0',
            'kategori'     => 'nullable|string|max:100',
            'kegiatan_id'  => 'nullable|exists:kegiatan,id',
            'bukti_nota'   => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'catatan'      => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('bukti_nota')) {
            $data['bukti_nota'] = $request->file('bukti_nota')->store('transaksi-dana', 'public');
        }

        $data['status']      = 'menunggu';
        $data['dibuat_oleh'] = Auth::id();

        TransaksiDana::create($data);
        return redirect()->route('transaksi-dana.index')->with('success', 'Transaksi berhasil dicatat.');
    }

    public function show(TransaksiDana $transaksiDana)
    {
        $transaksiDana->load(['kegiatan', 'dibuatOleh', 'divalidasiOleh']);
        return view('bendahara.transaksi.show', compact('transaksiDana'));
    }

    public function edit(TransaksiDana $transaksiDana)
    {
        $kegiatan = Kegiatan::orderBy('nama_kegiatan')->get();
        return view('bendahara.transaksi.edit', compact('transaksiDana', 'kegiatan'));
    }

    public function update(Request $request, TransaksiDana $transaksiDana)
    {
        $data = $request->validate([
            'tanggal'     => 'required|date',
            'keterangan'  => 'required|string|max:255',
            'jenis'       => 'required|in:masuk,keluar',
            'jumlah'      => 'required|numeric|min:0',
            'kategori'    => 'nullable|string|max:100',
            'kegiatan_id' => 'nullable|exists:kegiatan,id',
            'bukti_nota'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'catatan'     => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('bukti_nota')) {
            if ($transaksiDana->bukti_nota) {
                Storage::disk('public')->delete($transaksiDana->bukti_nota);
            }
            $data['bukti_nota'] = $request->file('bukti_nota')->store('transaksi-dana', 'public');
        }

        $transaksiDana->update($data);
        return redirect()->route('transaksi-dana.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(TransaksiDana $transaksiDana)
    {
        if ($transaksiDana->bukti_nota) {
            Storage::disk('public')->delete($transaksiDana->bukti_nota);
        }
        $transaksiDana->delete();
        return redirect()->route('transaksi-dana.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}

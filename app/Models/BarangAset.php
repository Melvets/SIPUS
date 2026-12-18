<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangAset extends Model
{
    use HasFactory;

    protected $table = 'barang_aset';

    protected $fillable = [
        'kode_barang', 'nama_barang', 'kategori', 'stok', 'satuan',
        'kondisi', 'lokasi_penyimpanan', 'keterangan',
    ];

    public function transaksi()
    {
        return $this->hasMany(TransaksiBarang::class);
    }

    public function peminjaman()
    {
        return $this->hasMany(PeminjamanBarang::class);
    }

    public function getKondisiLabelAttribute(): string
    {
        return match($this->kondisi) {
            'baik'         => 'Baik',
            'rusak_ringan' => 'Rusak Ringan',
            'rusak_berat'  => 'Rusak Berat',
            'tidak_layak'  => 'Tidak Layak',
            default        => $this->kondisi,
        };
    }

    public function getKondisiBadgeAttribute(): string
    {
        return match($this->kondisi) {
            'baik'         => 'success',
            'rusak_ringan' => 'warning',
            'rusak_berat'  => 'danger',
            'tidak_layak'  => 'dark',
            default        => 'secondary',
        };
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PeminjamanBarang extends Model
{
    use HasFactory;

    protected $table = 'peminjaman_barang';

    protected $fillable = [
        'kode_peminjaman', 'nama_peminjam', 'no_hp_peminjam', 'barang_aset_id',
        'jumlah', 'tanggal_pinjam', 'tanggal_kembali_rencana', 'tanggal_kembali_aktual',
        'status', 'kondisi_kembali', 'keterangan', 'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_pinjam'           => 'date',
        'tanggal_kembali_rencana'  => 'date',
        'tanggal_kembali_aktual'   => 'date',
    ];

    public function barang()
    {
        return $this->belongsTo(BarangAset::class, 'barang_aset_id');
    }

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'dipinjam'      => 'primary',
            'dikembalikan'  => 'success',
            'terlambat'     => 'danger',
            default         => 'secondary',
        };
    }

    public static function generateKode(): string
    {
        $prefix = 'PJM-' . date('Ymd') . '-';
        $last = static::where('kode_peminjaman', 'like', $prefix . '%')
            ->orderByDesc('id')->first();
        $seq = $last ? (intval(substr($last->kode_peminjaman, -4)) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}

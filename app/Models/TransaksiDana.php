<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiDana extends Model
{
    use HasFactory;

    protected $table = 'transaksi_dana';

    protected $fillable = [
        'tanggal', 'keterangan', 'jenis', 'jumlah', 'kategori',
        'kegiatan_id', 'bukti_nota', 'status', 'catatan',
        'dibuat_oleh', 'divalidasi_oleh', 'divalidasi_at',
    ];

    protected $casts = [
        'tanggal'       => 'date',
        'divalidasi_at' => 'datetime',
        'jumlah'        => 'decimal:2',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function divalidasiOleh()
    {
        return $this->belongsTo(User::class, 'divalidasi_oleh');
    }

    public function getJenisLabelAttribute(): string
    {
        return $this->jenis === 'masuk' ? 'Dana Masuk' : 'Dana Keluar';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu'   => 'warning',
            'divalidasi' => 'success',
            'ditolak'    => 'danger',
            default      => 'secondary',
        };
    }
}

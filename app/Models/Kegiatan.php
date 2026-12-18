<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'nama_kegiatan', 'deskripsi', 'lokasi', 'tanggal_mulai',
        'tanggal_selesai', 'bulan', 'tahun', 'jenis', 'status',
        'catatan', 'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_mulai'    => 'date',
        'tanggal_selesai'  => 'date',
    ];

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function dokumen()
    {
        return $this->hasMany(DokumenKegiatan::class);
    }

    public function transaksiDana()
    {
        return $this->hasMany(TransaksiDana::class);
    }

    public function delegasi()
    {
        return $this->hasMany(DelegasiKesehatan::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'direncanakan' => 'Direncanakan',
            'disetujui'    => 'Disetujui',
            'ditolak'      => 'Ditolak',
            'selesai'      => 'Selesai',
            default        => $this->status,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'direncanakan' => 'warning',
            'disetujui'    => 'success',
            'ditolak'      => 'danger',
            'selesai'      => 'secondary',
            default        => 'light',
        };
    }
}

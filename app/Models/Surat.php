<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $table = 'surat';

    protected $fillable = [
        'nomor_surat', 'perihal', 'jenis', 'tanggal_surat',
        'pengirim', 'tujuan', 'berkas', 'keterangan', 'dibuat_oleh',
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function getJenisLabelAttribute(): string
    {
        return $this->jenis === 'masuk' ? 'Surat Masuk' : 'Surat Keluar';
    }
}

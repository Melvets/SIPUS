<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelatihan extends Model
{
    use HasFactory;

    protected $table = 'pelatihan';

    protected $fillable = [
        'anggota_id', 'nama_pelatihan', 'jenis', 'tanggal_mulai',
        'tanggal_selesai', 'penyelenggara', 'lokasi', 'sertifikat', 'keterangan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function getJenisLabelAttribute(): string
    {
        return match($this->jenis) {
            'diklap'       => 'Diklap',
            'diklat'       => 'Diklat',
            'spesialisasi' => 'Spesialisasi',
            default        => 'Lainnya',
        };
    }
}

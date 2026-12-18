<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DelegasiKesehatan extends Model
{
    use HasFactory;

    protected $table = 'delegasi_kesehatan';

    protected $fillable = [
        'kegiatan_id', 'pengajuan_id', 'anggota_id',
        'peran', 'status', 'catatan', 'dibuat_oleh',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function pengajuan()
    {
        return $this->belongsTo(PengajuanTimKesehatan::class, 'pengajuan_id');
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function dibuatOleh()
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }
}

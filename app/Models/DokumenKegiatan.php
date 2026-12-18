<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenKegiatan extends Model
{
    use HasFactory;

    protected $table = 'dokumen_kegiatan';

    protected $fillable = [
        'kegiatan_id', 'judul', 'jenis', 'berkas', 'status',
        'catatan_komandan', 'divalidasi_oleh', 'divalidasi_at', 'dibuat_oleh',
    ];

    protected $casts = [
        'divalidasi_at' => 'datetime',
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
        return match($this->jenis) {
            'proposal' => 'Proposal',
            'lpj'      => 'LPJ',
            default    => 'Lainnya',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu'  => 'warning',
            'disetujui' => 'success',
            'revisi'    => 'info',
            'ditolak'   => 'danger',
            default     => 'secondary',
        };
    }
}

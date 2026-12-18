<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengajuanTimKesehatan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_tim_kesehatan';

    protected $fillable = [
        'kode_pengajuan', 'nama_acara', 'nama_pemohon', 'instansi_pemohon',
        'no_hp_pemohon', 'tanggal_acara', 'lokasi_acara', 'estimasi_peserta',
        'jumlah_personil_dibutuhkan', 'keterangan_tambahan', 'status',
        'catatan_komandan', 'diverifikasi_oleh', 'diverifikasi_at',
    ];

    protected $casts = [
        'tanggal_acara'    => 'date',
        'diverifikasi_at'  => 'datetime',
    ];

    public function diverifikasiOleh()
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function delegasi()
    {
        return $this->hasMany(DelegasiKesehatan::class, 'pengajuan_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'disetujui'           => 'Disetujui',
            'ditolak'             => 'Ditolak',
            default               => $this->status,
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'menunggu_verifikasi' => 'warning',
            'disetujui'           => 'success',
            'ditolak'             => 'danger',
            default               => 'secondary',
        };
    }

    public static function generateKode(): string
    {
        $prefix = 'PTK-' . date('Ymd') . '-';
        $last = static::where('kode_pengajuan', 'like', $prefix . '%')
            ->orderByDesc('id')->first();
        $seq = $last ? (intval(substr($last->kode_pengajuan, -4)) + 1) : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}

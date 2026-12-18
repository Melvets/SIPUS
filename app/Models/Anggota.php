<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'nim', 'nama', 'jenis_kelamin', 'angkatan', 'no_hp',
        'email', 'alamat', 'status', 'jabatan', 'foto',
    ];

    public function pelatihan()
    {
        return $this->hasMany(Pelatihan::class);
    }

    public function delegasi()
    {
        return $this->hasMany(DelegasiKesehatan::class);
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'aktif'       => 'Aktif',
            'tidak_aktif' => 'Tidak Aktif',
            'pengurus'    => 'Pengurus',
            default       => $this->status,
        };
    }
}

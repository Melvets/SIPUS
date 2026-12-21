<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nim',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // Role helpers
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function isKomandanWakil(): bool  { return $this->role === 'komandan_wakil'; }
    public function isOperasional(): bool    { return $this->role === 'operasional'; }
    public function isSekretaris(): bool     { return $this->role === 'sekretaris'; }
    public function isBendahara(): bool      { return $this->role === 'bendahara'; }
    public function isKegiatan(): bool       { return $this->role === 'kegiatan'; }
    public function isLogistik(): bool       { return $this->role === 'logistik'; }

    // Relationships
    public function kegiatanDibuat()
    {
        return $this->hasMany(Kegiatan::class, 'dibuat_oleh');
    }

    public function pengajuanDiverifikasi()
    {
        return $this->hasMany(PengajuanTimKesehatan::class, 'diverifikasi_oleh');
    }
}

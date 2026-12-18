<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'      => 'Komandan KSR',
                'username'  => 'komandan',
                'email'     => 'komandan@ksr-usm.ac.id',
                'password'  => Hash::make('password'),
                'role'      => 'komandan_wakil',
                'is_active' => true,
            ],
            [
                'name'      => 'Bidang Operasional',
                'username'  => 'operasional',
                'email'     => 'operasional@ksr-usm.ac.id',
                'password'  => Hash::make('password'),
                'role'      => 'operasional',
                'is_active' => true,
            ],
            [
                'name'      => 'Sekretaris',
                'username'  => 'sekretaris',
                'email'     => 'sekretaris@ksr-usm.ac.id',
                'password'  => Hash::make('password'),
                'role'      => 'sekretaris',
                'is_active' => true,
            ],
            [
                'name'      => 'Bendahara',
                'username'  => 'bendahara',
                'email'     => 'bendahara@ksr-usm.ac.id',
                'password'  => Hash::make('password'),
                'role'      => 'bendahara',
                'is_active' => true,
            ],
            [
                'name'      => 'Bidang Kegiatan',
                'username'  => 'kegiatan',
                'email'     => 'kegiatan@ksr-usm.ac.id',
                'password'  => Hash::make('password'),
                'role'      => 'kegiatan',
                'is_active' => true,
            ],
            [
                'name'      => 'Bidang Logistik',
                'username'  => 'logistik',
                'email'     => 'logistik@ksr-usm.ac.id',
                'password'  => Hash::make('password'),
                'role'      => 'logistik',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(['username' => $user['username']], $user);
        }
    }
}

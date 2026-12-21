<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     * New accounts are stored with is_active = false and must be approved
     * by Komandan / Wakil Komandan before they can log in.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'nim'      => ['required', 'string', 'max:50', 'unique:users,nim'],
            'role'     => ['required', 'in:sekretaris,bendahara,kegiatan,operasional,logistik,komandan_wakil'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username', 'alpha_dash'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'nim.unique'      => 'NIM tersebut sudah terdaftar di sistem.',
            'email.unique'    => 'Email tersebut sudah digunakan.',
            'username.unique' => 'Username sudah diambil, coba yang lain.',
            'username.alpha_dash' => 'Username hanya boleh mengandung huruf, angka, strip, dan garis bawah.',
            'role.in'         => 'Peran yang dipilih tidak valid.',
        ]);

        User::create([
            'name'      => $data['name'],
            'nim'       => $data['nim'],
            'role'      => $data['role'],
            'email'     => $data['email'],
            'username'  => $data['username'],
            'password'  => Hash::make($data['password']),
            'is_active' => false,   // awaiting approval by Komandan / Wakil Komandan
        ]);

        return redirect()->route('login')
            ->with('status', 'Pendaftaran berhasil. Akun Anda sedang menunggu persetujuan Komandan / Wakil Komandan sebelum dapat masuk ke dasbor.');
    }
}

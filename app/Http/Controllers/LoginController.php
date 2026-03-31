<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function prosesLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $email = $request->email;
        $password = $request->password;

        // Cari user berdasarkan email
        $user = User::where('email', $email)->first();

        // Jika user tidak ditemukan
        if (!$user) {
            return back()->with('error', 'Email tidak terdaftar');
        }

        // Verifikasi password
        if (!Hash::check($password, $user->password)) {
            return back()->with('error', 'Password salah');
        }

        // Update last login time
        $user->update(['last_login_at' => now()]);

        // Set session
        session([
            'user_id' => $user->id,
            'nama' => $user->name,
            'email' => $user->email,
            'role' => $user->role ?? 'peminjam'
        ]);

        // Redirect berdasarkan role
        if ($user->role == 'admin') {
            return redirect('/dashboard');
        } elseif ($user->role == 'petugas') {
            return redirect('/petugas/buku');
        } else {
            return redirect('/user/dashboard');
        }
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
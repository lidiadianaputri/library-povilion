<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function prosesRegister(Request $request)
    {
        try {
            // Validasi input
            $request->validate([
                'name' => 'required|string|min:3|max:100',
                'email' => 'required|email|unique:users,email',
                'telepon' => 'required|string|min:10|max:15',
                'password' => 'required|string|min:6|confirmed'
            ], [
                'name.required' => 'Nama lengkap wajib diisi',
                'name.min' => 'Nama minimal 3 karakter',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar, silakan gunakan email lain',
                'telepon.required' => 'Nomor telepon wajib diisi',
                'telepon.min' => 'Nomor telepon minimal 10 digit',
                'password.required' => 'Password wajib diisi',
                'password.min' => 'Password minimal 6 karakter',
                'password.confirmed' => 'Konfirmasi password tidak cocok'
            ]);

            // Validasi Gmail
            if (!str_ends_with(strtolower($request->email), '@gmail.com')) {
                return back()
                    ->withInput()
                    ->with('error', 'Hanya email Gmail yang diperbolehkan (@gmail.com)');
            }

            // Buat user baru
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'telepon' => $request->telepon,
                'password' => Hash::make($request->password),
                'role' => 'peminjam' // Default role untuk user yang register
            ]);

            // AUTO LOGIN setelah register
            session([
                'user_id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'logged_in' => true
            ]);

            return redirect()->route('user.dashboard')
                ->with('success', 'Selamat datang di Pavilion Library! Registrasi berhasil.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Registrasi gagal: ' . $e->getMessage());
        }
    }
}

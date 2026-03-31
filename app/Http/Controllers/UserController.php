<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Ulasan;

class UserController extends Controller
{
    public function index()
    {
        // Hanya ambil user dengan role peminjam
        $users = User::where('role', 'peminjam')
                    ->latest()
                    ->get();
        return view('users.index', compact('users'));
    }
    
    public function show($id)
    {
        $userId = session('user_id');
        $buku = Buku::findOrFail($id);
        
        // Cek apakah user pernah meminjam buku ini
        $pernahPinjam = Peminjaman::where('user_id', $userId)
            ->where('buku_id', $id)
            ->exists();
        
        // Cek apakah user sudah memberi ulasan
        $sudahUlasan = Ulasan::where('user_id', $userId)
            ->where('buku_id', $id)
            ->exists();
        
        return view('user.detail', compact('buku', 'pernahPinjam', 'sudahUlasan'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'User berhasil dihapus.');
    }
}
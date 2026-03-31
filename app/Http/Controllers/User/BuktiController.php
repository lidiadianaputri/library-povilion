<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class BuktiController extends Controller
{
    // Menampilkan semua bukti peminjaman user
    public function index()
    {
        $userId = session('user_id');
        
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.bukti-peminjaman', compact('peminjaman'));
    }

    // Menampilkan detail bukti untuk dicetak
    public function show($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);
        
        // Cek apakah peminjaman milik user yang login
        if ($peminjaman->user_id != session('user_id')) {
            abort(403, 'Unauthorized');
        }

        return view('user.bukti', compact('peminjaman'));
    }
}

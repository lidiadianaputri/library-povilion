<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use Carbon\Carbon;

class PageController extends Controller
{
    public function landing()
    {
        // Buku terbaru untuk ditampilkan (6 buku)
        $bukuTerbaru = Buku::latest()->take(6)->get();
        
        // Buku populer (paling banyak dipinjam)
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->take(4)
            ->get();
        
        return view('landing', compact('bukuTerbaru', 'bukuPopuler'));
    }

    public function register()
    {
        return view('auth.register');
    }

    public function dashboard()
    {
        // Total Buku
        $totalBuku = Buku::count();
        
        // Total User (hanya role peminjam)
        $totalUser = User::where('role', 'peminjam')->count();
        
        // Total Buku Dipinjam (hanya yang sudah disetujui dan belum kembali)
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')
            ->where('status_peminjaman', 'disetujui')
            ->count();
        
        // Total Terlambat (disetujui, belum kembali, tanggal sudah lewat)
        $totalTerlambat = Peminjaman::where('status', 'dipinjam')
            ->where('status_peminjaman', 'disetujui')
            ->where('tanggal_kembali', '<', Carbon::now())
            ->count();
        
        // Buku Terbaru (5 buku terakhir ditambahkan)
        $bukuTerbaru = Buku::latest()->take(5)->get();
        
        // Peminjaman Terbaru (5 peminjaman terakhir)
        $peminjamanTerbaru = Peminjaman::with('buku')
            ->latest()
            ->take(5)
            ->get();
        
        // Buku Paling Populer (paling banyak dipinjam)
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalBuku',
            'totalUser',
            'totalDipinjam',
            'totalTerlambat',
            'bukuTerbaru',
            'peminjamanTerbaru',
            'bukuPopuler'
        ));
    }
}

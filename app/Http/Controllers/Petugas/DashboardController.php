<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik untuk dashboard petugas
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
        $totalPengembalian = Peminjaman::where('status', 'kembali')
            ->whereDate('updated_at', Carbon::today())
            ->count();
        $totalTerlambat = Peminjaman::where('status', 'dipinjam')
            ->where('tanggal_kembali', '<', Carbon::now())
            ->count();

        // Peminjaman yang perlu dikonfirmasi (status pending jika ada)
        $peminjamanPending = Peminjaman::with(['buku', 'user'])
            ->where('status', 'dipinjam')
            ->latest()
            ->take(5)
            ->get();

        // Buku dengan stok menipis
        $bukuStokMenipis = Buku::where('stok', '>', 0)
            ->where('stok', '<=', 3)
            ->orderBy('stok', 'asc')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalBuku',
            'totalPeminjaman',
            'totalPengembalian',
            'totalTerlambat',
            'peminjamanPending',
            'bukuStokMenipis'
        ));
    }
}

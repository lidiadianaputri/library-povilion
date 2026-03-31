<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Carbon\Carbon;

class UserDashboardController extends Controller
{
    public function index()
    {
        $userId = session('user_id');

        // AUTO-RETURN: Kembalikan buku otomatis jika sudah 2 hari setelah tenggat waktu
        $this->autoReturnOverdueBooks($userId);

        // Statistik
        $totalDipinjam = Peminjaman::where('user_id', $userId)
            ->where('status', 'dipinjam')
            ->count();

        $totalUlasan = Ulasan::where('user_id', $userId)->count();

        // Buku populer (yang paling banyak dipinjam)
        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderBy('peminjaman_count', 'desc')
            ->first();

        // Semua buku untuk ditampilkan
        $semuaBuku = Buku::latest()->get();

        // Riwayat peminjaman terbaru (3 terakhir)
        $riwayatPeminjaman = Peminjaman::with('buku')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        // Ulasan terbaru (2 terakhir)
        $ulasanTerbaru = Ulasan::with('buku')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(2)
            ->get();

        return view('user.dashboard-new', compact(
            'totalDipinjam',
            'totalUlasan',
            'bukuPopuler',
            'semuaBuku',
            'riwayatPeminjaman',
            'ulasanTerbaru'
        ));
    }

    /**
     * Auto-return buku yang sudah terlambat 2 hari dari tenggat waktu
     */
    private function autoReturnOverdueBooks($userId)
    {
        // Ambil semua peminjaman yang masih dipinjam
        $overdueBooks = Peminjaman::with('buku')
            ->where('user_id', $userId)
            ->where('status', 'dipinjam')
            ->get();

        $autoReturnedCount = 0;

        foreach ($overdueBooks as $peminjaman) {
            $tanggalKembali = Carbon::parse($peminjaman->tanggal_kembali);
            $now = Carbon::now();
            
            // Hitung selisih hari dari tenggat waktu
            $daysOverdue = $now->diffInDays($tanggalKembali, false);
            
            // Jika sudah lewat 2 hari dari tenggat waktu (daysOverdue akan negatif jika terlambat)
            if ($daysOverdue <= -2) {
                // Update status menjadi kembali
                $peminjaman->status = 'kembali';
                $peminjaman->save();

                // Kembalikan stok buku
                $peminjaman->buku->increment('stok');
                
                $autoReturnedCount++;
            }
        }

        // Jika ada buku yang dikembalikan otomatis, beri notifikasi
        if ($autoReturnedCount > 0) {
            session()->flash('info', "Sistem telah otomatis mengembalikan {$autoReturnedCount} buku yang terlambat lebih dari 2 hari.");
        }
    }
}

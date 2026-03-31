<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function ajukanUlang(Request $request, $id)
    {
        try {
            $request->validate([
                'tanggal_pinjam'  => 'required|date',
                'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            ]);

            $peminjaman = Peminjaman::where('id', $id)
                ->where('user_id', session('user_id'))
                ->where('status_peminjaman', 'ditolak')
                ->firstOrFail();

            // Cek stok buku masih ada
            if ($peminjaman->buku->stok <= 0) {
                return back()->with('error', 'Maaf, stok buku sedang habis.');
            }

            $peminjaman->update([
                'status_peminjaman'  => 'pending',
                'status'             => 'dipinjam',
                'status_pengembalian'=> 'belum',
                'tanggal_pinjam'     => $request->tanggal_pinjam,
                'tanggal_kembali'    => $request->tanggal_kembali,
            ]);

            return redirect()->route('user.riwayat')->with('success', 'Pengajuan peminjaman berhasil diajukan ulang! Silakan menunggu konfirmasi petugas.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function store(Request $request, $id)
    {
        try {
            $request->validate([
                'tanggal_pinjam'   => 'required|date',
                'tanggal_kembali'  => 'required|date|after_or_equal:tanggal_pinjam',
                'no_telepon'       => 'required'
            ]);

            // Cek session
            if (!session()->has('user_id')) {
                return redirect('/login')->with('error', 'Silakan login terlebih dahulu');
            }

            $buku = Buku::findOrFail($id);

            // Cek apakah user sudah meminjam buku yang sama dan belum dikembalikan
            $peminjamanAktif = Peminjaman::where('user_id', session('user_id'))
                ->where('buku_id', $id)
                ->where('status', '!=', 'kembali')
                ->whereIn('status_peminjaman', ['pending', 'disetujui'])
                ->first();

            if ($peminjamanAktif) {
                return back()->with('error', 'Anda masih memiliki peminjaman aktif untuk buku ini.');
            }

            if ($buku->stok <= 0) {
                return back()->with('error', 'Maaf, stok buku habis.');
            }

            // Simpan peminjaman dengan status pending (belum dikurangi stok)
            Peminjaman::create([
                'user_id'         => session('user_id'),
                'nama_peminjam'   => session('nama'),
                'buku_id'         => $buku->id,
                'no_telepon'      => $request->no_telepon,
                'tanggal_pinjam'  => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status'          => 'dipinjam',
                'status_peminjaman' => 'pending'
            ]);

            return redirect()->route('user.dashboard')->with('success', 'Pengajuan peminjaman berhasil! Silakan menunggu konfirmasi dari petugas.');

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RiwayatController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Cek notifikasi peminjaman yang disetujui
        $notifikasiPeminjaman = Peminjaman::with('buku')
            ->where('user_id', $userId)
            ->where('notifikasi_peminjaman', true)
            ->first();

        // Cek notifikasi pengembalian yang dikonfirmasi
        $notifikasiPengembalian = Peminjaman::with('buku')
            ->where('user_id', $userId)
            ->where('notifikasi_pengembalian', true)
            ->first();

        // Reset flag notifikasi setelah ditampilkan
        if ($notifikasiPeminjaman) {
            $notifikasiPeminjaman->notifikasi_peminjaman = false;
            $notifikasiPeminjaman->save();
        }

        if ($notifikasiPengembalian) {
            $notifikasiPengembalian->notifikasi_pengembalian = false;
            $notifikasiPengembalian->save();
        }

        return view('user.riwayat-new', compact('peminjaman', 'notifikasiPeminjaman', 'notifikasiPengembalian'));
    }

    public function kembalikan($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);
            
            // Cek apakah peminjaman milik user yang login
            if ($peminjaman->user_id != session('user_id')) {
                return back()->with('error', 'Anda tidak memiliki akses');
            }

            // Cek apakah sudah diajukan
            if ($peminjaman->status_pengembalian == 'diajukan') {
                return back()->with('info', 'Pengembalian sudah diajukan, menunggu konfirmasi petugas');
            }

            // Update status pengembalian menjadi diajukan
            $peminjaman->status_pengembalian = 'diajukan';
            $peminjaman->save();

            return back()->with('success', 'Pengembalian berhasil diajukan! Silakan menunggu konfirmasi dari petugas.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengajukan pengembalian: ' . $e->getMessage());
        }
    }

    public function bukti($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);
        
        // Cek apakah peminjaman milik user yang login
        if ($peminjaman->user_id != session('user_id')) {
            abort(403, 'Unauthorized');
        }

        // Cek apakah sudah disetujui petugas
        if ($peminjaman->status_peminjaman != 'disetujui') {
            return back()->with('error', 'Bukti hanya bisa dicetak setelah peminjaman disetujui oleh petugas');
        }

        return view('user.bukti', compact('peminjaman'));
    }

    public function ulasan($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);
        
        // Cek apakah peminjaman milik user yang login
        if ($peminjaman->user_id != session('user_id')) {
            return back()->with('error', 'Anda tidak memiliki akses');
        }

        // Hanya boleh ulasan jika buku sudah dikembalikan (status = kembali)
        if ($peminjaman->status != 'kembali') {
            return back()->with('error', 'Anda hanya bisa memberikan ulasan setelah buku dikembalikan dan dikonfirmasi petugas.');
        }

        // Cek apakah sudah ada ulasan
        $existingUlasan = Ulasan::where('user_id', session('user_id'))
            ->where('buku_id', $peminjaman->buku_id)
            ->first();

        if ($existingUlasan) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
        }

        return view('user.ulasan', compact('peminjaman'));
    }

    public function storeUlasan(Request $request, $id)
    {
        try {
            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'pesan' => 'required|string|min:10'
            ]);

            $peminjaman = Peminjaman::findOrFail($id);

            // Cek apakah peminjaman milik user yang login
            if ($peminjaman->user_id != session('user_id')) {
                return back()->with('error', 'Anda tidak memiliki akses');
            }

            // Cek apakah sudah ada ulasan
            $existingUlasan = Ulasan::where('user_id', session('user_id'))
                ->where('buku_id', $peminjaman->buku_id)
                ->first();

            if ($existingUlasan) {
                return back()->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
            }

            // Simpan ulasan
            Ulasan::create([
                'user_id' => session('user_id'),
                'buku_id' => $peminjaman->buku_id,
                'rating' => $request->rating,
                'nama' => session('nama'),
                'pesan' => $request->pesan
            ]);

            return redirect()->route('user.riwayat')->with('success', 'Ulasan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan ulasan: ' . $e->getMessage());
        }
    }
}

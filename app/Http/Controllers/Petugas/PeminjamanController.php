<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['buku', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    public function konfirmasiKembali($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status == 'kembali') {
                return back()->with('error', 'Buku sudah dikembalikan sebelumnya');
            }

            // Update status menjadi kembali dan konfirmasi pengembalian
            $peminjaman->status = 'kembali';
            $peminjaman->status_pengembalian = 'dikonfirmasi';
            $peminjaman->notifikasi_pengembalian = true; // Flag untuk notifikasi
            $peminjaman->save();

            // Kembalikan stok buku
            $peminjaman->buku->increment('stok');

            return back()->with('success', 'Pengembalian buku berhasil dikonfirmasi!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal konfirmasi pengembalian: ' . $e->getMessage());
        }
    }

    public function konfirmasiPeminjaman($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status_peminjaman == 'disetujui') {
                return back()->with('error', 'Peminjaman sudah disetujui sebelumnya');
            }

            // Cek stok buku
            if ($peminjaman->buku->stok <= 0) {
                return back()->with('error', 'Stok buku habis, tidak bisa disetujui');
            }

            // Update status peminjaman dan kurangi stok
            $peminjaman->status_peminjaman = 'disetujui';
            $peminjaman->notifikasi_peminjaman = true; // Flag untuk notifikasi
            $peminjaman->save();

            // Kurangi stok buku
            $peminjaman->buku->decrement('stok');

            return back()->with('success', 'Peminjaman berhasil disetujui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menyetujui peminjaman: ' . $e->getMessage());
        }
    }

    public function tolakPeminjaman($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status_peminjaman == 'ditolak') {
                return back()->with('error', 'Peminjaman sudah ditolak sebelumnya');
            }

            // Update status peminjaman
            $peminjaman->status_peminjaman = 'ditolak';
            $peminjaman->save();

            return back()->with('success', 'Peminjaman ditolak');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak peminjaman: ' . $e->getMessage());
        }
    }

    public function tolakPengembalian($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status_pengembalian != 'diajukan') {
                return back()->with('error', 'Tidak ada pengajuan pengembalian untuk ditolak');
            }

            $peminjaman->status_pengembalian = 'belum';
            $peminjaman->save();

            return back()->with('success', 'Pengajuan pengembalian ditolak.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak pengembalian: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            // Jika peminjaman sudah disetujui dan belum dikembalikan, kembalikan stok
            if ($peminjaman->status_peminjaman == 'disetujui' && $peminjaman->status != 'kembali') {
                $peminjaman->buku->increment('stok');
            }

            $peminjaman->delete();

            return back()->with('success', 'Data peminjaman berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}

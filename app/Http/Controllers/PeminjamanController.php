<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Ambil semua data peminjaman + relasi buku
        $peminjaman = Peminjaman::with('buku')
            ->latest()
            ->get();

        // Ambil semua buku untuk dropdown
        $buku = Buku::all();

        return view('peminjaman.index', compact('peminjaman','buku'));
    }

    public function store(Request $request)
    {
        $buku = Buku::findOrFail($request->buku_id);
    
        if ($buku->stok <= 0) {
            return back()->with('error','Stok habis');
        }
    
        // Admin langsung approve, jadi stok langsung dikurangi
        $buku->decrement('stok');
    
        Peminjaman::create([
            'user_id' => null,
            'nama_peminjam' => $request->nama_peminjam,
            'buku_id' => $request->buku_id,
            'no_telepon' => $request->no_telepon ?? '-',
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam',
            'status_peminjaman' => 'disetujui', // Admin langsung approve
            'status_pengembalian' => 'belum'
        ]);
    
        return back()->with('success','Peminjaman berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        // Kembalikan stok hanya jika status berubah ke kembali DAN peminjaman sudah disetujui
        if ($request->status == 'kembali' && $peminjaman->status != 'kembali') {
            if ($peminjaman->status_peminjaman == 'disetujui') {
                $peminjaman->buku->increment('stok');
            }
            $peminjaman->status_pengembalian = 'dikonfirmasi';
        }

        $peminjaman->status = $request->status;
        $peminjaman->save();

        return back()->with('success', 'Status berhasil diupdate');
    }

    public function cetak($id)
    {
        $peminjaman = Peminjaman::with(['buku', 'user'])->findOrFail($id);
        return view('peminjaman.cetak', compact('peminjaman'));
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        // Jika peminjaman sudah disetujui dan belum dikembalikan, kembalikan stok
        if (isset($peminjaman->status_peminjaman) && $peminjaman->status_peminjaman == 'disetujui' && $peminjaman->status != 'kembali') {
            $peminjaman->buku->increment('stok');
        } elseif (!isset($peminjaman->status_peminjaman) && $peminjaman->status == 'dipinjam') {
            // Untuk data lama yang belum punya status_peminjaman
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return back()->with('success','Data berhasil dihapus');
    }
}
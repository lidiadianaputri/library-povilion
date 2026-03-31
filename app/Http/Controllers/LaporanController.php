<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $query = Peminjaman::with(['buku', 'user']);

        // Filter berdasarkan tanggal jika ada input
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('tanggal_pinjam', [$tanggalAwal, $tanggalAkhir]);
        }

        $peminjaman = $query->orderBy('tanggal_pinjam', 'desc')->get();
        $buku = Buku::all();

        return view('laporan.index', compact('peminjaman', 'buku', 'tanggalAwal', 'tanggalAkhir'));
    }

    public function cetak(Request $request)
    {
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $query = Peminjaman::with(['buku', 'user']);

        // Filter berdasarkan tanggal jika ada input
        if ($tanggalAwal && $tanggalAkhir) {
            $query->whereBetween('tanggal_pinjam', [$tanggalAwal, $tanggalAkhir]);
        }

        $peminjaman = $query->orderBy('tanggal_pinjam', 'desc')->get();
        $buku = Buku::all();

        return view('laporan.cetak', compact('peminjaman', 'buku', 'tanggalAwal', 'tanggalAkhir'));
    }
}

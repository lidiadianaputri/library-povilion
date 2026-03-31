<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jenis = $request->get('jenis', 'buku');
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $data = [];

        if ($jenis == 'buku') {
            $data = Buku::orderBy('judul', 'asc')->get();
        } elseif ($jenis == 'peminjaman') {
            $query = Peminjaman::with(['buku', 'user']);
            
            if ($tanggalAwal && $tanggalAkhir) {
                $query->whereBetween('tanggal_pinjam', [$tanggalAwal, $tanggalAkhir]);
            }
            
            $data = $query->orderBy('tanggal_pinjam', 'desc')->get();
        }

        return view('petugas.laporan.index', compact('jenis', 'data', 'tanggalAwal', 'tanggalAkhir'));
    }

    public function cetak(Request $request)
    {
        $jenis = $request->get('jenis', 'buku');
        $tanggalAwal = $request->tanggal_awal;
        $tanggalAkhir = $request->tanggal_akhir;

        $data = [];

        if ($jenis == 'buku') {
            $data = Buku::orderBy('judul', 'asc')->get();
        } elseif ($jenis == 'peminjaman') {
            $query = Peminjaman::with(['buku', 'user']);
            
            if ($tanggalAwal && $tanggalAkhir) {
                $query->whereBetween('tanggal_pinjam', [$tanggalAwal, $tanggalAkhir]);
            }
            
            $data = $query->orderBy('tanggal_pinjam', 'desc')->get();
        }

        return view('petugas.laporan.cetak', compact('jenis', 'data', 'tanggalAwal', 'tanggalAkhir'));
    }
}

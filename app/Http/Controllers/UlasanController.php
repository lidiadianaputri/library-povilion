<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;

class UlasanController extends Controller
{
    /* ===============================
       LIST ULASAN ADMIN
    =============================== */
    public function index()
    {
        $ulasan = Ulasan::with(['buku', 'user'])
            ->latest()
            ->get();

        return view('auth.ulasan_admin', compact('ulasan'));
    }


    /* ===============================
       HAPUS ULASAN
    =============================== */
    public function destroy($id)
    {
        $ulasan = Ulasan::findOrFail($id);
        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus');
    }
}

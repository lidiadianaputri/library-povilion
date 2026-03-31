<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Buku;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::latest()->get();
        $totalBuku = Buku::count();
        $totalUlasan = Ulasan::count();

        return view('kategori.index', compact(
            'kategori',
            'totalBuku',
            'totalUlasan'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required'
        ]);

        Kategori::create($request->all());

        return back();
    }

    public function destroy($id)
    {
        Kategori::destroy($id);

        return back();
    }
}

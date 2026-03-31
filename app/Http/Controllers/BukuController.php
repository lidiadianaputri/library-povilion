<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Kategori;


class BukuController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN SEMUA BUKU
    |--------------------------------------------------------------------------
    */
    public function index()
{
    $buku = Buku::latest()->get();
    $kategori = Kategori::all(); // 🔥 TAMBAH INI

    return view('buku.index', compact('buku','kategori'));
}

    /*
    |--------------------------------------------------------------------------
    | SIMPAN BUKU BARU
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'penerbit'  => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',

            // 🔥 diperbaiki
            'tahun'     => 'required|integer|min:1900|max:' . date('Y'),
            'stok'      => 'required|integer|min:0',

            'cover'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // upload cover jika ada
        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('cover', 'public');
        }

        Buku::create($data);

        return back()->with('success', 'Buku berhasil ditambahkan');
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE DATA BUKU
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $data = $request->validate([
            'judul'     => 'required|string|max:255',
            'penulis'   => 'required|string|max:255',
            'penerbit'  => 'required|string|max:255',
            'kategori'  => 'required|string|max:255',
            'tahun'     => 'required|integer|min:1900|max:' . date('Y'),
            'stok' => 'required|integer',

            'cover'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Jika upload cover baru → hapus lama
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('cover')) {

            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }

            $data['cover'] = $request->file('cover')->store('cover', 'public');
        }

        else {

            // 🔥 WAJIB → pakai cover lama
            $data['cover'] = $buku->cover;
        }

        $buku->update($data);

        return back()->with('success', 'Buku berhasil diupdate');
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS BUKU
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // hapus cover juga
        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return back()->with('success', 'Buku berhasil dihapus');
    }
}

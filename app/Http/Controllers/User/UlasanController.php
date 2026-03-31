<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    // Menampilkan semua ulasan user
    public function index()
    {
        $userId = session('user_id');
        
        $ulasan = Ulasan::with('buku')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.ulasan-saya-new', compact('ulasan'));
    }

    // Form tambah ulasan dari detail buku
    public function create($bukuId)
    {
        $userId = session('user_id');
        $buku = Buku::findOrFail($bukuId);
        
        // CEK APAKAH USER PERNAH MEMINJAM BUKU INI DAN SUDAH DIKEMBALIKAN
        $pernahPinjam = Peminjaman::where('user_id', $userId)
            ->where('buku_id', $bukuId)
            ->where('status', 'kembali')
            ->exists();

        if (!$pernahPinjam) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda hanya bisa memberi ulasan setelah buku dikembalikan dan dikonfirmasi petugas.');
        }

        // Cek apakah sudah ada ulasan
        $existingUlasan = Ulasan::where('user_id', $userId)
            ->where('buku_id', $bukuId)
            ->first();

        if ($existingUlasan) {
            return redirect()->route('user.ulasan.index')
                ->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
        }

        return view('user.ulasan-form', compact('buku'));
    }

    // Simpan ulasan baru
    public function store(Request $request)
    {
        try {
            $userId = session('user_id');

            $request->validate([
                'buku_id' => 'required|exists:buku,id',
                'rating' => 'required|integer|min:1|max:5',
                'pesan' => 'required|string|min:10|max:1000'
            ], [
                'rating.required' => 'Rating wajib diisi',
                'rating.min' => 'Rating minimal 1 bintang',
                'rating.max' => 'Rating maksimal 5 bintang',
                'pesan.required' => 'Ulasan wajib diisi',
                'pesan.min' => 'Ulasan minimal 10 karakter',
                'pesan.max' => 'Ulasan maksimal 1000 karakter'
            ]);

            // CEK APAKAH USER PERNAH MEMINJAM BUKU INI DAN SUDAH DIKEMBALIKAN
            $pernahPinjam = Peminjaman::where('user_id', $userId)
                ->where('buku_id', $request->buku_id)
                ->where('status', 'kembali')
                ->exists();

            if (!$pernahPinjam) {
                return back()->with('error', 'Anda hanya bisa memberi ulasan setelah buku dikembalikan dan dikonfirmasi petugas.');
            }

            // Cek apakah sudah ada ulasan
            $existingUlasan = Ulasan::where('user_id', $userId)
                ->where('buku_id', $request->buku_id)
                ->first();

            if ($existingUlasan) {
                return back()->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
            }

            // Simpan ulasan
            Ulasan::create([
                'user_id' => $userId,
                'buku_id' => $request->buku_id,
                'rating' => $request->rating,
                'nama' => session('nama'),
                'pesan' => $request->pesan
            ]);

            return redirect()->route('user.ulasan.index')
                ->with('success', 'Ulasan berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menambahkan ulasan: ' . $e->getMessage());
        }
    }

    // Form edit ulasan
    public function edit($id)
    {
        $ulasan = Ulasan::with('buku')->findOrFail($id);
        
        // Cek apakah ulasan milik user yang login
        if ($ulasan->user_id != session('user_id')) {
            return redirect()->route('user.ulasan.index')
                ->with('error', 'Anda tidak memiliki akses');
        }

        return view('user.ulasan-edit', compact('ulasan'));
    }

    // Update ulasan
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'rating' => 'required|integer|min:1|max:5',
                'pesan' => 'required|string|min:10|max:1000'
            ], [
                'rating.required' => 'Rating wajib diisi',
                'rating.min' => 'Rating minimal 1 bintang',
                'rating.max' => 'Rating maksimal 5 bintang',
                'pesan.required' => 'Ulasan wajib diisi',
                'pesan.min' => 'Ulasan minimal 10 karakter',
                'pesan.max' => 'Ulasan maksimal 1000 karakter'
            ]);

            $ulasan = Ulasan::findOrFail($id);

            // Cek apakah ulasan milik user yang login
            if ($ulasan->user_id != session('user_id')) {
                return back()->with('error', 'Anda tidak memiliki akses');
            }

            // Update ulasan
            $ulasan->update([
                'rating' => $request->rating,
                'pesan' => $request->pesan
            ]);

            return redirect()->route('user.ulasan.index')
                ->with('success', 'Ulasan berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memperbarui ulasan: ' . $e->getMessage());
        }
    }

    // Hapus ulasan
    public function destroy($id)
    {
        try {
            $ulasan = Ulasan::findOrFail($id);

            // Cek apakah ulasan milik user yang login
            if ($ulasan->user_id != session('user_id')) {
                return back()->with('error', 'Anda tidak memiliki akses');
            }

            $ulasan->delete();

            return back()->with('success', 'Ulasan berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus ulasan: ' . $e->getMessage());
        }
    }
}

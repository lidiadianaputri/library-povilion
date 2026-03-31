<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index()
    {
        // Ambil semua user dengan role 'petugas'
        $petugas = User::where('role', 'petugas')->get();
        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email|ends_with:@gmail.com',
            'password' => 'required|min:6',
            'telepon' => 'nullable|string|max:15'
        ], [
            'email.ends_with' => 'Email harus menggunakan @gmail.com'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
            'telepon' => $request->telepon,
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function show($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        return view('petugas.show', compact('petugas'));
    }

    public function edit($id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        return view('petugas.edit', compact('petugas'));
    }

    public function update(Request $request, $id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id . '|ends_with:@gmail.com',
            'password' => 'nullable|min:6',
            'telepon' => 'nullable|string|max:15'
        ], [
            'email.ends_with' => 'Email harus menggunakan @gmail.com'
        ]);
        
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'telepon' => $request->telepon,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $petugas->update($data);

        return redirect()->route('petugas.index')->with('success', 'Data petugas berhasil diupdate!');
    }

    public function destroy($id)
    {
        try {
            $petugas = User::where('role', 'petugas')->findOrFail($id);
            $petugas->delete();
            
            return redirect()->back()->with('success', 'Petugas berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus petugas: ' . $e->getMessage());
        }
    }
}

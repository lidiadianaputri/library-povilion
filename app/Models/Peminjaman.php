<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman'; // 🔥 WAJIB TAMBAH INI

    protected $fillable = [
        'user_id',
        'nama_peminjam',
        'buku_id',
        'no_telepon',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'status_peminjaman',
        'status_pengembalian',
        'notifikasi_peminjaman',
        'notifikasi_pengembalian',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
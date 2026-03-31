<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan - Petugas</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#87CEEB;
    position:relative;
    overflow-x:hidden;
    min-height:100vh;
}

.main{
    margin-left:280px;
    padding:40px;
    position:relative;
    z-index:1;
}

.page-title{
    background:white;
    color:#1e3a8a;
    padding:25px 30px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    margin-bottom:35px;
    font-size:24px;
    font-weight:600;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.filter{
    display:flex;
    gap:15px;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.filter select,
.filter input{
    padding:10px 15px;
    border-radius:8px;
    border:1px solid #ddd;
    outline:none;
    transition:0.3s;
}

.filter select:focus,
.filter input:focus{
    border-color:#1e3a8a;
    box-shadow:0 0 0 3px rgba(30,58,138,0.1);
}

.btn{
    padding:10px 18px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-weight:600;
    transition:0.3s;
    text-decoration:none;
    display:inline-block;
    font-size:14px;
}

.btn-primary{
    background:#1e3a8a;
    color:white;
}

.btn-primary:hover{
    background:#1e40af;
    transform:translateY(-2px);
}

.btn-success{
    background:#10b981;
    color:white;
}

.btn-success:hover{
    background:#059669;
    transform:translateY(-2px);
}

.btn-warning{
    background:#f59e0b;
    color:white;
}

.btn-warning:hover{
    background:#d97706;
    transform:translateY(-2px);
}

.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

thead{
    background:#1e3a8a;
    color:white;
}

th, td{
    padding:14px;
    text-align:left;
    font-size:13px;
}

tbody tr{
    border-bottom:1px solid #eee;
    transition:0.2s;
}

tbody tr:hover{
    background:#f8fafc;
}

.badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
}

.badge-success{
    background:#10b981;
    color:white;
}

.badge-warning{
    background:#f59e0b;
    color:white;
}

.info-box{
    background:#eff6ff;
    border:1px solid #bfdbfe;
    padding:12px;
    border-radius:8px;
    margin-bottom:20px;
    font-size:13px;
    color:#1e40af;
}
</style>

</head>

<body>

@include('components.clouds')
@include('components.sidebar')

<div class="main">

<div class="page-title">📊 Cetak Laporan</div>

<div class="card">
    <form method="GET" action="{{ route('petugas.laporan.index') }}" class="filter">
        <select name="jenis" required>
            <option value="buku" {{ $jenis == 'buku' ? 'selected' : '' }}>Laporan Data Buku</option>
            <option value="peminjaman" {{ $jenis == 'peminjaman' ? 'selected' : '' }}>Laporan Peminjaman</option>
        </select>

        <input type="date" name="tanggal_awal" value="{{ $tanggalAwal ?? '' }}" placeholder="Tanggal Awal">
        <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir ?? '' }}" placeholder="Tanggal Akhir">

        <button type="submit" class="btn btn-primary">🔍 Tampilkan</button>
        <a href="{{ route('petugas.laporan.index') }}" class="btn btn-warning">🔄 Reset</a>
        <a href="{{ route('petugas.laporan.cetak', ['jenis' => $jenis, 'tanggal_awal' => $tanggalAwal ?? '', 'tanggal_akhir' => $tanggalAkhir ?? '']) }}" class="btn btn-success" target="_blank">🖨️ Cetak PDF</a>
    </form>

    @if($jenis == 'peminjaman' && $tanggalAwal && $tanggalAkhir)
    <div class="info-box">
        📅 Menampilkan data dari <strong>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}</strong> sampai <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</strong>
    </div>
    @endif

    <div style="padding:15px; background:#f8fafc; border-radius:8px; margin-bottom:15px; font-weight:600; color:#475569;">
        Total Data: {{ $data->count() }}
    </div>

    <div class="table-wrapper">
        @if($jenis == 'buku')
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Kategori</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->penulis }}</td>
                    <td>{{ $item->penerbit }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->tahun }}</td>
                    <td>
                        @if($item->stok > 0)
                            <span class="badge badge-success">{{ $item->stok }}</span>
                        @else
                            <span class="badge badge-warning">Habis</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#94a3b8; padding:40px;">Tidak ada data buku</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_peminjam ?? ($item->user->name ?? 'User Dihapus') }}</td>
                    <td>{{ $item->buku->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</td>
                    <td>
                        @if($item->status == 'kembali')
                            <span class="badge badge-success">Dikembalikan</span>
                        @else
                            <span class="badge badge-warning">Dipinjam</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#94a3b8; padding:40px;">Tidak ada data peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        @endif
    </div>
</div>

</div>
</body>
</html>

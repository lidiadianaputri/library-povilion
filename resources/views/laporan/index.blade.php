@include('components.clouds')
@include('components.sidebar')

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Laporan Pavilion</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<script>
// Only restore scroll if there was an action (not on first visit)
const scrollKey = 'scroll_' + window.location.pathname;
const actionKey = 'action_' + window.location.pathname;
if (sessionStorage.getItem(actionKey) === 'true') {
    const savedScroll = sessionStorage.getItem(scrollKey);
    if (savedScroll) {
        window.scrollTo(0, parseInt(savedScroll));
    }
}
</script>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#87CEEB;
    min-height:100vh;
    padding:40px;
    margin-left:280px;
    position:relative;
    z-index:1;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.95);
    backdrop-filter:blur(10px);
    padding:30px;
    border-radius:15px;
    box-shadow:0 15px 35px rgba(0,0,0,0.2);
}

/* TITLE */
.card h2{
    margin-bottom:25px;
    font-weight:700;
    color:#1e3c72;
    text-align:center;
}

/* FILTER */
.filter{
    display:flex;
    gap:15px;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
}

.filter input{
    padding:10px 15px;
    border-radius:8px;
    border:1px solid #ddd;
    outline:none;
    transition:0.3s;
}

.filter input:focus{
    border-color:#1e3c72;
    box-shadow:0 0 0 3px rgba(30,60,114,0.2);
}

/* BUTTON */
.btn{
    padding:10px 18px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-weight:500;
    transition:0.3s;
    text-decoration:none;
    display:inline-block;
}

.btn-primary{
    background:#1e3c72;
    color:white;
}

.btn-primary:hover{
    background:#16325c;
    transform:translateY(-2px);
}

.btn-success{
    background:#28a745;
    color:white;
}

.btn-success:hover{
    background:#1e7e34;
    transform:translateY(-2px);
}

.btn-warning{
    background:#ffc107;
    color:#000;
}

.btn-warning:hover{
    background:#e0a800;
    transform:translateY(-2px);
}

/* TABLE */
.table-wrapper{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

thead{
    background:#1e3c72;
    color:white;
}

th, td{
    padding:14px;
    text-align:center;
}

tbody tr{
    border-bottom:1px solid #eee;
    transition:0.2s;
}

tbody tr:hover{
    background:#f2f6ff;
}

th{
    font-weight:600;
}

/* BADGE */
.badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
    font-weight:500;
}

.badge-kembali{
    background:#d4edda;
    color:#155724;
}

.badge-pinjam{
    background:#fff3cd;
    color:#856404;
}

/* RESPONSIVE */
@media(max-width:768px){
    body{
        margin-left:0;
    }
}
</style>
</head>

<body>

<div class="card">

<h2>📊 Laporan Peminjaman Buku</h2>

<form method="GET" action="{{ route('laporan.index') }}" class="filter">
    <input type="date" name="tanggal_awal" value="{{ $tanggalAwal ?? '' }}" placeholder="Tanggal Awal">
    <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir ?? '' }}" placeholder="Tanggal Akhir">

    <button type="submit" class="btn btn-primary">🔍 Filter</button>
    <a href="{{ route('laporan.index') }}" class="btn btn-warning">🔄 Reset</a>
    <a href="{{ route('laporan.cetak', ['tanggal_awal' => $tanggalAwal ?? '', 'tanggal_akhir' => $tanggalAkhir ?? '']) }}" class="btn btn-success" target="_blank">🖨️ Cetak</a>
</form>

@if($tanggalAwal && $tanggalAkhir)
<div style="margin-bottom:15px; padding:12px; background:#e0f2fe; border-radius:8px; color:#0369a1; font-size:14px;">
    📅 Menampilkan data dari <strong>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }}</strong> sampai <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</strong>
</div>
@endif

<div class="table-wrapper">
<div style="padding:15px; background:#f8fafc; border-bottom:2px solid #e2e8f0; font-weight:600; color:#475569;">
    Total Data: {{ $peminjaman->count() }} peminjaman
</div>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Nama Buku</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_peminjam ?? ($item->user->name ?? 'User Dihapus') }}</td>
            <td>{{ $item->buku->judul }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</td>
            <td>
                @if($item->status == 'kembali')
                    <span class="badge badge-kembali">Dikembalikan</span>
                @else
                    <span class="badge badge-pinjam">Dipinjam</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center; padding:40px; color:#94a3b8;">
                <div style="font-size:48px; margin-bottom:10px;">📭</div>
                <div style="font-size:16px; font-weight:600;">Tidak ada data peminjaman</div>
                <div style="font-size:13px; margin-top:5px;">Coba ubah filter tanggal atau tambah data peminjaman baru</div>
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

</div>

</body>
</html>

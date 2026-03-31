<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Peminjaman</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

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
}

.main{
    margin-left:280px;
    padding:40px;
    position:relative;
    z-index:1;
}

.page-title{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:25px 30px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.15);
    margin-bottom:35px;
    font-size:24px;
    font-weight:600;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:35px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.form-grid input,
.form-grid select{
    padding:12px 14px;
    border-radius:12px;
    border:1px solid #ddd;
    background:#f9fafc;
    font-size:14px;
}

.btn{
    border:none;
    padding:10px 18px;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    color:white;
}

.btn-add{
    background:linear-gradient(135deg,#2ecc71,#27ae60);
}

.btn-delete{
    background:linear-gradient(135deg,#e74c3c,#c0392b);
}

.badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:600;
    display:inline-block;
}

.badge-success{
    background:#d4edda;
    color:#155724;
}

.badge-primary{
    background:#cfe2ff;
    color:#084298;
}

.badge-danger{
    background:#f8d7da;
    color:#842029;
}

.table-wrapper{
    background:white;
    border-radius:20px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    overflow:hidden;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e3c72;
    color:white;
    padding:15px;
}

td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #eee;
}
</style>

</head>

<body>

@include('components.clouds')
@include('components.sidebar')

<div class="main">

<div class="page-title">📚 Data Peminjaman Buku</div>

<!-- FORM HANYA UNTUK USER -->
@auth
    @if(auth()->user()->role == 'user')
    <div class="card">
        <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf
        <div class="form-grid">
            <!-- Nama otomatis dari user login -->
            <input type="text" name="nama_peminjam" value="{{ auth()->user()->name }}" readonly required>

            <select name="buku_id" required>
                <option value="">Pilih Buku</option>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}">{{ $b->judul }}</option>
                @endforeach
            </select>

            <input type="date" name="tanggal_pinjam" required>
            <input type="date" name="tanggal_kembali" required>
        </div>
        <br>
        <button type="submit" class="btn btn-add">+ Tambah</button>
        </form>
    </div>
    @endif
@endauth

<!-- TABLE SEMUA PEMINJAMAN -->
<div class="table-wrapper">

@if(session('success'))
    <div style="padding:14px 20px; background:#d1fae5; color:#065f46; border-left:4px solid #10b981; margin:20px 20px 0;">
        ✓ {{ session('success') }}
    </div>
@endif

<table>
<thead>
<tr>
<th>No</th>
<th>Nama Peminjam</th>
<th>Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@forelse($peminjaman as $p)
<tr>
<td>{{ $loop->iteration }}</td>
<td>{{ $p->nama_peminjam ?? '-' }}</td>
<td>{{ $p->buku->judul ?? '-' }}</td>
<td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
<td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
<td>
    @if($p->status == 'kembali')
        <span class="badge badge-success">✅ Dikembalikan</span>
    @elseif($p->status_peminjaman == 'ditolak')
        <span class="badge badge-danger">❌ Ditolak</span>
    @elseif($p->status_peminjaman == 'pending')
        <span class="badge" style="background:#fef3c7;color:#92400e;">⏳ Menunggu</span>
    @elseif(\Carbon\Carbon::parse($p->tanggal_kembali)->isPast() && $p->status == 'dipinjam')
        <span class="badge badge-danger">⚠️ Terlambat</span>
    @else
        <span class="badge badge-primary">📖 Dipinjam</span>
    @endif
</td>
<td>
    <a href="{{ route('peminjaman.cetak', $p->id) }}" target="_blank"
        class="btn" style="background:linear-gradient(135deg,#1e3a8a,#1e40af); font-size:12px; padding:8px 14px; text-decoration:none; display:inline-block;">
        🖨️ Cetak
    </a>
</td>
</tr>
@empty
<tr>
    <td colspan="7" style="text-align:center; color:#94a3b8; padding:40px;">Belum ada data peminjaman</td>
</tr>
@endforelse
</tbody>
</table>
</div>

</div>
</body>
</html>
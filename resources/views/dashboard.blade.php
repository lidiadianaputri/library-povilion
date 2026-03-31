<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Pavilion</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #87CEEB;
    position: relative;
    overflow-x: hidden;
}

/* ==================== MAIN ==================== */
.main {
    margin-left: 280px;
    padding: 40px;
    position: relative;
    z-index: 1;
    min-height: 100vh;
}

/* ==================== HEADER ==================== */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header h1 {
    color: #1e293b;
    font-size: 28px;
    font-weight: 700;
}

.clock {
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    padding: 12px 20px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
    font-weight: 600;
    font-size: 14px;
    color: white;
}

/* ==================== SEARCH ==================== */
.search-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
}

.search-bar input {
    flex: 1;
    padding: 12px 18px;
    border-radius: 12px;
    border: 2px solid #e2e8f0;
    font-size: 14px;
    transition: 0.3s;
}

.search-bar input:focus {
    outline: none;
    border-color: #1e3a8a;
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1);
}

.search-bar button {
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    color: white;
    border: none;
    padding: 12px 28px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: 0.3s;
}

.search-bar button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(30, 58, 138, 0.4);
}

/* ==================== STATS ==================== */
.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat {
    background: white;
    color: #1e293b;
    padding: 25px;
    border-radius: 15px;
    font-size: 14px;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    border-left: 4px solid #1e3a8a;
    cursor: pointer;
}

.stat:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(30, 58, 138, 0.15);
}

.stat-icon {
    font-size: 28px;
    margin-bottom: 8px;
}

.stat-label {
    font-size: 13px;
    opacity: 0.9;
    margin-bottom: 5px;
}

.stat h2 {
    font-size: 28px;
    margin-top: 3px;
    font-weight: 700;
}

.stat:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.stat:nth-child(1) {
    background: #3b82f6;
}

.stat:nth-child(2) {
    background: #10b981;
}

.stat:nth-child(3) {
    background: #f59e0b;
}

.stat:nth-child(4) {
    background: #ef4444;
}

/* ==================== SECTION ==================== */
.section {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    margin-bottom: 20px;
}

.section-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 18px;
    color: #1e3c72;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ==================== GRID BUKU ==================== */
.grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 15px;
}

.book-card {
    background: white;
    border-radius: 12px;
    padding: 12px;
    text-align: center;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
    transition: 0.3s;
    border: 2px solid transparent;
}

.book-card:hover {
    transform: translateY(-3px);
    border-color: #1e3c72;
    box-shadow: 0 5px 18px rgba(30, 60, 114, 0.15);
}

.book-card img {
    width: 100%;
    height: 130px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 10px;
}

.book-title {
    font-weight: 600;
    font-size: 13px;
    color: #1e3c72;
    margin-bottom: 4px;
    line-height: 1.3;
}

.book-author {
    font-size: 11px;
    color: #777;
}

.book-count {
    margin-top: 6px;
    font-size: 11px;
    color: #11998e;
    font-weight: 600;
}

/* ==================== TABLE ==================== */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #f8fafc;
}

th {
    padding: 10px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
}

td {
    padding: 12px 10px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
    color: #475569;
}

tbody tr:hover {
    background: #f8fafc;
}

.badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 600;
    display: inline-block;
}

.badge-success {
    background: #d1fae5;
    color: #065f46;
}

.badge-primary {
    background: #dbeafe;
    color: #1e40af;
}

.badge-danger {
    background: #fee2e2;
    color: #991b1b;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 1200px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .grid {
        grid-template-columns: repeat(3, 1fr);
    }
}

@media (max-width: 768px) {
    .main {
        margin-left: 0;
        padding: 20px;
    }
    
    .stats,
    .grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .header h1 {
        font-size: 24px;
    }
}

</style>
</head>

<body>

@include('components.clouds')
@include('components.sidebar')

<div class="main">

    <!-- HEADER -->
    <div class="header">
        <h1>📊 Dashboard Pavilion</h1>
        <div class="clock" id="clock"></div>
    </div>

    <!-- SEARCH -->
    <div class="search-bar">
        <input type="search" id="searchInput" placeholder="🔍 Cari buku atau penulis...">
        <button onclick="searchBook()">Cari</button>
    </div>

    <!-- STATS -->
    <div class="stats">
        <a href="{{ route('buku.index') }}" class="stat" style="text-decoration:none; color:inherit;">
            <div class="stat-icon">📚</div>
            <div class="stat-label">Total Buku</div>
            <h2>{{ $totalBuku }}</h2>
        </a>

        <a href="{{ route('user.index') }}" class="stat" style="text-decoration:none; color:inherit;">
            <div class="stat-icon">👥</div>
            <div class="stat-label">Total User</div>
            <h2>{{ $totalUser }}</h2>
        </a>

        <a href="{{ route('peminjaman.index') }}" class="stat" style="text-decoration:none; color:inherit;">
            <div class="stat-icon">📦</div>
            <div class="stat-label">Sedang Dipinjam</div>
            <h2>{{ $totalDipinjam }}</h2>
        </a>

        <a href="{{ route('peminjaman.index') }}" class="stat" style="text-decoration:none; color:inherit;">
            <div class="stat-icon">⚠️</div>
            <div class="stat-label">Terlambat</div>
            <h2>{{ $totalTerlambat }}</h2>
        </a>
    </div>

    <!-- BUKU TERBARU -->
    <div class="section">
        <h3 class="section-title">📖 Buku Terbaru</h3>
        <div class="grid">
            @forelse($bukuTerbaru as $b)
            <div class="book-card">
                @if($b->cover)
                    <img src="{{ asset('storage/'.$b->cover) }}" alt="{{ $b->judul }}">
                @else
                    <img src="https://via.placeholder.com/150x200/1e3c72/ffffff?text=Buku" alt="Cover Buku">
                @endif
                <div class="book-title">{{ Str::limit($b->judul, 30) }}</div>
                <div class="book-author">{{ $b->penulis }}</div>
            </div>
            @empty
            <p style="grid-column: 1/-1; text-align: center; color: #94a3b8;">Belum ada buku</p>
            @endforelse
        </div>
    </div>

    <!-- BUKU POPULER -->
    <div class="section">
        <h3 class="section-title">🔥 Buku Paling Populer</h3>
        <div class="grid">
            @forelse($bukuPopuler as $b)
            <div class="book-card">
                @if($b->cover)
                    <img src="{{ asset('storage/'.$b->cover) }}" alt="{{ $b->judul }}">
                @else
                    <img src="https://via.placeholder.com/150x200/11998e/ffffff?text=Buku" alt="Cover Buku">
                @endif
                <div class="book-title">{{ Str::limit($b->judul, 30) }}</div>
                <div class="book-author">{{ $b->penulis }}</div>
                <div class="book-count">📊 {{ $b->peminjaman_count }} peminjaman</div>
            </div>
            @empty
            <p style="grid-column: 1/-1; text-align: center; color: #94a3b8;">Belum ada data peminjaman</p>
            @endforelse
        </div>
    </div>

    <!-- PEMINJAMAN TERBARU -->
    <div class="section">
        <h3 class="section-title">📋 Peminjaman Terbaru</h3>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanTerbaru as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama_peminjam }}</td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                    <td>
                        @if($p->status == 'kembali')
                            <span class="badge badge-success">✅ Dikembalikan</span>
                        @elseif($p->status_peminjaman == 'ditolak')
                            <span class="badge badge-danger">❌ Ditolak</span>
                        @elseif($p->status_peminjaman == 'pending')
                            <span class="badge" style="background:#fef3c7;color:#92400e;">⏳ Menunggu</span>
                        @elseif(\Carbon\Carbon::parse($p->tanggal_kembali)->isPast() && $p->status != 'kembali')
                            <span class="badge badge-danger">⚠️ Terlambat</span>
                        @else
                            <span class="badge badge-primary">📖 Dipinjam</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #94a3b8;">Belum ada peminjaman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
/* JAM REALTIME */
const clock = document.getElementById("clock");
function updateClock() {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');
    clock.innerText = `${hours}:${minutes}:${seconds}`;
}
updateClock();
setInterval(updateClock, 1000);

/* SEARCH */
function searchBook() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    
    document.querySelectorAll(".book-card").forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(input) ? "block" : "none";
    });
}

// Search on Enter key
document.getElementById("searchInput").addEventListener("keypress", function(e) {
    if (e.key === "Enter") {
        searchBook();
    }
});

// Reset search when input is cleared
document.getElementById("searchInput").addEventListener("input", function(e) {
    if (e.target.value === "") {
        document.querySelectorAll(".book-card").forEach(card => {
            card.style.display = "block";
        });
    }
});
</script>

</body>
</html>

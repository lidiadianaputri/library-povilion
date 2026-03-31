<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Petugas - Pavilion Library</title>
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

/* SIDEBAR */
.sidebar {
    width: 280px;
    height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
    color: white;
    display: flex;
    flex-direction: column;
    box-shadow: 4px 0 20px rgba(0, 0, 0, 0.15);
    z-index: 100;
}

.sidebar-header {
    padding: 30px 20px;
    text-align: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(0, 0, 0, 0.1);
}

.sidebar-logo {
    font-size: 48px;
    margin-bottom: 10px;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

.sidebar-title {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 5px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
}

.sidebar-subtitle {
    font-size: 12px;
    font-weight: 400;
    opacity: 0.8;
    text-transform: uppercase;
    letter-spacing: 1px;
}
    color: white;
    display: flex;
    flex-direction: column;
    box-shadow: 5px 0 25px rgba(0,0,0,0.2);
    z-index: 100;
}

.sidebar-header {
    padding: 25px 20px;
    text-align: center;
    font-size: 20px;
    font-weight: 700;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.sidebar-menu {
    flex: 1;
    overflow-y: auto;
    padding: 25px 15px;
}

.sidebar-menu::-webkit-scrollbar {
    width: 6px;
}

.sidebar-menu::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
}

.sidebar-menu::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.2);
    border-radius: 3px;
}

.menu {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
    color: white;
    padding: 14px 18px;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
}

.sidebar a::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    width: 4px;
    height: 100%;
    background: white;
    transform: scaleY(0);
    transition: transform 0.3s ease;
}

.sidebar a:hover::before,
.sidebar a.active::before {
    transform: scaleY(1);
}

.sidebar a:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: translateX(5px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.sidebar a.active {
    background: rgba(255, 255, 255, 0.2);
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.sidebar a span:first-child {
    font-size: 20px;
    width: 24px;
    text-align: center;
}

.sidebar-footer {
    padding: 20px 15px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(0, 0, 0, 0.1);
}

.logout-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-weight: 600;
    font-size: 15px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}

.logout-btn:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
}

.logout-btn span:first-child {
    font-size: 20px;
}

/* MAIN */
.main {
    margin-left: 280px;
    padding: 25px;
    position: relative;
    z-index: 1;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.header h1 {
    color: #1e3a8a;
    font-size: 26px;
}

/* STATS */
.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.stat:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

.stat-icon {
    font-size: 40px;
    margin-bottom: 10px;
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #1e3a8a;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 14px;
    color: #64748b;
}

/* SECTION */
.section {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

.section-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e3a8a;
    margin-bottom: 20px;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #f8fafc;
}

th {
    padding: 12px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
}

td {
    padding: 14px 12px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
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
    background: #10b981;
    color: white;
}

.badge-danger {
    background: #ef4444;
    color: white;
}

.badge-warning {
    background: #f59e0b;
    color: white;
}

.btn {
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: inline-block;
    transition: 0.3s;
    border: none;
    cursor: pointer;
}

.btn-primary {
    background: #3b82f6;
    color: white;
}

.btn-primary:hover {
    background: #2563eb;
}

.alert {
    padding: 12px 16px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #6ee7b7;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}
</style>
</head>

<body>

@include('components.clouds')

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">📚</div>
        <div class="sidebar-title">Pavilion Library</div>
        <div class="sidebar-subtitle">Petugas Panel</div>
    </div>
    
    <div class="sidebar-menu">
        <div class="menu">
            <a href="{{ route('petugas.buku.index') }}">
                <span>📚</span>
                <span>Kelola Buku</span>
            </a>
            <a href="{{ route('petugas.kategori.index') }}">
                <span>📂</span>
                <span>Kelola Kategori</span>
            </a>
            <a href="{{ route('petugas.peminjaman.index') }}">
                <span>📖</span>
                <span>Peminjaman</span>
            </a>
            <a href="{{ route('petugas.laporan.index') }}">
                <span>📊</span>
                <span>Laporan</span>
            </a>
        </div>
    </div>
    
    <div class="sidebar-footer">
        <a href="/logout" class="logout-btn">
            <span>🚪</span>
            <span>Logout</span>
        </a>
    </div>
</div>

<!-- MAIN -->
<div class="main">
    <div class="header">
        <h1>📊 Dashboard Petugas</h1>
        <div style="color:#1e3a8a; font-weight:600;">
            Halo, {{ session('nama', 'Petugas') }}!
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            ✗ {{ session('error') }}
        </div>
    @endif

    <!-- STATS -->
    <div class="stats">
        <div class="stat">
            <div class="stat-icon">📚</div>
            <div class="stat-number">{{ $totalBuku }}</div>
            <div class="stat-label">Total Buku</div>
        </div>

        <div class="stat">
            <div class="stat-icon">📖</div>
            <div class="stat-number">{{ $totalPeminjaman }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>

        <div class="stat">
            <div class="stat-icon">✅</div>
            <div class="stat-number">{{ $totalPengembalian }}</div>
            <div class="stat-label">Pengembalian Hari Ini</div>
        </div>

        <div class="stat">
            <div class="stat-icon">⚠️</div>
            <div class="stat-number">{{ $totalTerlambat }}</div>
            <div class="stat-label">Terlambat</div>
        </div>
    </div>

    <!-- PEMINJAMAN AKTIF -->
    <div class="section">
        <h3 class="section-title">📖 Peminjaman Aktif</h3>
        <table>
            <thead>
                <tr>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamanPending as $p)
                <tr>
                    <td>{{ $p->nama_peminjam ?? ($p->user->name ?? 'User Dihapus') }}</td>
                    <td>{{ $p->buku->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                    <td>
                        @if(\Carbon\Carbon::parse($p->tanggal_kembali)->isPast())
                            <span class="badge badge-danger">Terlambat</span>
                        @else
                            <span class="badge badge-success">Aktif</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#94a3b8;">Tidak ada peminjaman aktif</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- BUKU STOK MENIPIS -->
    <div class="section">
        <h3 class="section-title">⚠️ Buku Stok Menipis</h3>
        <table>
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukuStokMenipis as $b)
                <tr>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->kategori }}</td>
                    <td>
                        <span class="badge badge-warning">{{ $b->stok }} tersisa</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:#94a3b8;">Semua buku stok aman</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

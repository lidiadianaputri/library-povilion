@extends('user.layouts.app')

@section('title', 'Dashboard')
@section('menu-dashboard', 'active')

@section('extra-css')
<style>
/* ==================== GREETING ==================== */
.greeting-section {
    margin-bottom: 25px;
}

.greeting-text {
    font-size: 26px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 5px;
}

.greeting-subtitle {
    font-size: 14px;
    color: #64748b;
}

/* ==================== STATS CARDS ==================== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    display: flex;
    align-items: center;
    gap: 20px;
    transition: all 0.3s ease;
    border: 1px solid #f1f5f9;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    border-color: transparent;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
}

.stat-icon.blue {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25);
}

.stat-icon.orange {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
}

.stat-icon.red {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
}

.stat-info {
    flex: 1;
}

.stat-info h3 {
    font-size: 13px;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 6px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.stat-info .number {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1;
}

.stat-info .subtitle {
    font-size: 12px;
    color: #94a3b8;
    margin-top: 4px;
}

/* ==================== BOOKS GRID ==================== */
.books-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.book-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    border: 1px solid #f1f5f9;
}

.book-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    border-color: transparent;
}

.book-cover-grid {
    width: 100%;
    height: 260px;
    object-fit: cover;
}

.book-info-grid {
    padding: 16px;
}

.book-title-grid {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 6px;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-author-grid {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 10px;
}

.book-stock {
    margin-top: 8px;
}

/* ==================== SECTION ==================== */
.section {
    background: white;
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    margin-bottom: 25px;
    border: 1px solid #f1f5f9;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #f1f5f9;
}

.section-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 10px;
}

.view-all-btn {
    color: #3b82f6;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.3s ease;
}

.view-all-btn:hover {
    color: #2563eb;
    gap: 8px;
}

/* ==================== TABLE ==================== */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: #f8fafc;
    border-radius: 8px;
}

th {
    padding: 12px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

td {
    padding: 16px 12px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
    color: #475569;
}

tbody tr:last-child td {
    border-bottom: none;
}

tbody tr {
    transition: all 0.2s ease;
}

tbody tr:hover {
    background: #f8fafc;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 1024px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .books-grid {
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    }
}

@media (max-width: 768px) {
    .greeting-text {
        font-size: 22px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .books-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }
}
</style>
@endsection

@section('content')

<!-- GREETING -->
<div class="greeting-section">
    <div class="greeting-text">Selamat Datang, {{ session('nama', 'User') }}! 👋</div>
    <div class="greeting-subtitle">Jelajahi koleksi buku terbaik kami dan tingkatkan pengetahuan Anda</div>
</div>

<!-- STATS CARDS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">📚</div>
        <div class="stat-info">
            <h3>Buku Dipinjam</h3>
            <div class="number">{{ $totalDipinjam }}</div>
            <div class="subtitle">Sedang Dipinjam</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">⭐</div>
        <div class="stat-info">
            <h3>Ulasan Saya</h3>
            <div class="number">{{ $totalUlasan }}</div>
            <div class="subtitle">Ulasan Diberikan</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon red">🔥</div>
        <div class="stat-info">
            <h3>Buku Populer</h3>
            <div class="number" style="font-size:16px; line-height:1.3;">{{ $bukuPopuler ? $bukuPopuler->judul : 'Belum ada' }}</div>
        </div>
    </div>
</div>

<!-- KOLEKSI BUKU PAVILION -->
<div class="section">
    <div class="section-header">
        <div class="section-title">📚 Koleksi Buku Pavilion</div>
        <a href="#" class="view-all-btn">Lihat Semua →</a>
    </div>
    
    <div class="books-grid">
        @forelse($semuaBuku as $buku)
        <a href="{{ route('user.buku.show', $buku->id) }}" class="book-card">
            @if($buku->cover)
                <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover-grid" alt="{{ $buku->judul }}">
            @else
                <img src="https://via.placeholder.com/190x260/3b82f6/ffffff?text=Buku" class="book-cover-grid" alt="Cover Buku">
            @endif
            <div class="book-info-grid">
                <div class="book-title-grid">{{ $buku->judul }}</div>
                <div class="book-author-grid">{{ $buku->penulis }}</div>
                <div class="book-stock">
                    @if($buku->stok > 0)
                        <span class="badge badge-success">Stok: {{ $buku->stok }}</span>
                    @else
                        <span class="badge badge-danger">Habis</span>
                    @endif
                </div>
            </div>
        </a>
        @empty
        <p style="color:#94a3b8; text-align:center; grid-column:1/-1;">Belum ada buku</p>
        @endforelse
    </div>
</div>

<!-- RIWAYAT PEMINJAMAN -->
<div class="section">
    <div class="section-header">
        <div class="section-title">📦 Riwayat Peminjaman</div>
        <a href="{{ route('user.riwayat') }}" class="view-all-btn">Lihat Semua →</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayatPeminjaman as $item)
            <tr>
                <td><strong>{{ $item->buku->judul }}</strong></td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</td>
                <td>
                    @if($item->status == 'kembali')
                        <span class="badge badge-success">Dikembalikan</span>
                    @elseif(\Carbon\Carbon::parse($item->tanggal_kembali)->isPast() && $item->status == 'dipinjam')
                        <span class="badge badge-danger">Terlambat</span>
                    @else
                        <span class="badge badge-primary">Dipinjam</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center; color:#94a3b8;">Belum ada riwayat peminjaman</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ULASAN BUKU -->
<div class="section">
    <div class="section-header">
        <div class="section-title">📖 Ulasan Buku</div>
        <a href="{{ route('user.ulasan.index') }}" class="view-all-btn">Lihat Semua →</a>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Ulasan</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ulasanTerbaru as $ulasan)
            <tr>
                <td><strong>{{ $ulasan->buku->judul }}</strong></td>
                <td>{{ Str::limit($ulasan->pesan, 50) }}</td>
                <td>
                    <div class="rating">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star {{ $i <= $ulasan->rating ? '' : 'empty' }}">⭐</span>
                        @endfor
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" style="text-align:center; color:#94a3b8;">Belum ada ulasan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection

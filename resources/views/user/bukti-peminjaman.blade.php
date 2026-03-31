@extends('user.layouts.app')

@section('title', 'Bukti Peminjaman')
@section('menu-bukti', 'active')

@section('extra-css')
<style>
.stats-card {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 30px;
    box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
}

.stats-card h2 {
    font-size: 32px;
    margin-bottom: 5px;
}

.stats-card p {
    opacity: 0.9;
    font-size: 14px;
}

.bukti-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 20px;
}

.bukti-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    transition: 0.3s;
}

.bukti-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.bukti-header {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    padding: 20px;
}

.bukti-id {
    font-size: 14px;
    opacity: 0.9;
    margin-bottom: 5px;
}

.bukti-title {
    font-size: 18px;
    font-weight: 600;
}

.bukti-body {
    padding: 20px;
}

.bukti-info {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.book-cover-mini {
    width: 60px;
    height: 80px;
    border-radius: 8px;
    object-fit: cover;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
}

.book-details {
    flex: 1;
}

.book-title-mini {
    font-size: 15px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 5px;
}

.book-author-mini {
    font-size: 13px;
    color: #64748b;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 15px;
}

.info-item {
    background: #f8fafc;
    padding: 10px;
    border-radius: 8px;
}

.info-label {
    font-size: 11px;
    color: #64748b;
    text-transform: uppercase;
    margin-bottom: 3px;
}

.info-value {
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
}

.bukti-footer {
    padding: 15px 20px;
    background: #f8fafc;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.btn-cetak {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: 0.2s;
    display: inline-block;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.2);
}

.btn-cetak:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}
</style>
@endsection

@section('content')
<div class="page-title">📋 Bukti Peminjaman</div>

<div class="stats-card">
    <h2>{{ $peminjaman->count() }}</h2>
    <p>Total Bukti Peminjaman Tersedia</p>
</div>

<div class="bukti-grid">
    @forelse($peminjaman as $item)
    <div class="bukti-card">
        <div class="bukti-header">
            <div class="bukti-id">Bukti #{{ $item->id }}</div>
            <div class="bukti-title">{{ $item->buku->judul }}</div>
        </div>

        <div class="bukti-body">
            <div class="bukti-info">
                @if($item->buku->cover)
                    <img src="{{ asset('storage/' . $item->buku->cover) }}" class="book-cover-mini">
                @else
                    <img src="https://via.placeholder.com/60x80?text=Buku" class="book-cover-mini">
                @endif

                <div class="book-details">
                    <div class="book-title-mini">{{ Str::limit($item->buku->judul, 30) }}</div>
                    <div class="book-author-mini">{{ $item->buku->penulis }}</div>
                    <span class="badge badge-{{ $item->status == 'dipinjam' ? 'primary' : 'success' }}" style="margin-top:5px;">
                        {{ $item->status == 'dipinjam' ? 'Dipinjam' : 'Dikembalikan' }}
                    </span>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Peminjam</div>
                    <div class="info-value">{{ $item->nama_peminjam }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">No Telepon</div>
                    <div class="info-value">{{ $item->no_telepon }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Pinjam</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Tanggal Kembali</div>
                    <div class="info-value">{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}</div>
                </div>
            </div>
        </div>

        <div class="bukti-footer">
            <span style="font-size:12px; color:#64748b;">
                Dibuat: {{ $item->created_at->format('d M Y') }}
            </span>
            <a href="{{ route('user.bukti.show', $item->id) }}" class="btn-cetak" target="_blank">
                🖨️ Cetak
            </a>
        </div>
    </div>
    @empty
    <div class="section" style="grid-column:1/-1;">
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <p>Belum ada bukti peminjaman</p>
            <p style="font-size:13px; margin-top:10px;">Pinjam buku untuk mendapatkan bukti peminjaman</p>
        </div>
    </div>
    @endforelse
</div>
@endsection

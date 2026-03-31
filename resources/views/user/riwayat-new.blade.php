@extends('user.layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('menu-riwayat', 'active')

@section('extra-css')
<style>
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}

.page-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-subtitle {
    font-size: 13px;
    color: #64748b;
    margin-top: 4px;
}

/* FILTER TABS */
.filter-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.filter-tab {
    padding: 8px 18px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: 2px solid #e2e8f0;
    background: white;
    color: #64748b;
    transition: all 0.2s ease;
}

.filter-tab.active, .filter-tab:hover {
    background: #1e3a8a;
    color: white;
    border-color: #1e3a8a;
}

/* LOAN CARD */
.loan-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    margin-bottom: 16px;
    overflow: hidden;
    border: 1px solid #f1f5f9;
    transition: box-shadow 0.2s ease;
}

.loan-card:hover {
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}

.loan-card-header {
    padding: 14px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #f1f5f9;
}

.loan-id {
    font-size: 13px;
    font-weight: 600;
    color: #94a3b8;
}

.loan-card-body {
    padding: 20px;
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

.book-cover {
    width: 80px;
    height: 110px;
    border-radius: 8px;
    object-fit: cover;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    flex-shrink: 0;
}

.book-details {
    flex: 1;
}

.book-title {
    font-size: 17px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 4px;
}

.book-author {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 14px;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 8px 20px;
    margin-bottom: 16px;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.info-label {
    font-size: 11px;
    font-weight: 600;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.4px;
}

.info-value {
    font-size: 13px;
    font-weight: 500;
    color: #334155;
}

.overdue-tag {
    font-size: 12px;
    color: #ef4444;
    font-weight: 600;
}

.loan-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    padding-top: 4px;
}

/* STATUS BADGES */
.badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.badge-success  { background: #d1fae5; color: #065f46; }
.badge-primary  { background: #dbeafe; color: #1e40af; }
.badge-danger   { background: #fee2e2; color: #991b1b; }
.badge-warning  { background: #fef3c7; color: #92400e; }
.badge-purple   { background: #ede9fe; color: #5b21b6; }

/* BUTTONS */
.btn {
    padding: 9px 16px;
    border: none;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn:hover { transform: translateY(-1px); }

.btn-primary  { background: #3b82f6; color: white; }
.btn-primary:hover  { background: #2563eb; box-shadow: 0 4px 12px rgba(59,130,246,0.3); }

.btn-success  { background: #10b981; color: white; }
.btn-success:hover  { background: #059669; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }

.btn-warning  { background: #f59e0b; color: white; }
.btn-warning:hover  { background: #d97706; box-shadow: 0 4px 12px rgba(245,158,11,0.3); }

.btn-danger   { background: #ef4444; color: white; }
.btn-danger:hover   { background: #dc2626; box-shadow: 0 4px 12px rgba(239,68,68,0.3); }

.btn-disabled {
    background: #f1f5f9;
    color: #94a3b8;
    cursor: not-allowed;
}

.btn-disabled:hover { transform: none; box-shadow: none; }

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
}

.empty-icon { font-size: 64px; margin-bottom: 16px; opacity: 0.4; }
.empty-text { font-size: 16px; color: #94a3b8; font-weight: 500; }

/* MODAL */
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}

.modal-box {
    background: white;
    border-radius: 20px;
    padding: 36px;
    max-width: 460px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    text-align: center;
}

.modal-icon  { font-size: 56px; margin-bottom: 16px; }
.modal-title { font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 10px; }
.modal-desc  { font-size: 14px; color: #64748b; line-height: 1.6; margin-bottom: 6px; }
.modal-book  { font-size: 16px; font-weight: 600; color: #3b82f6; margin: 12px 0; }

.modal-form-group {
    text-align: left;
    margin-bottom: 14px;
}

.modal-form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 6px;
}

.modal-form-group input[type="date"] {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s;
}

.modal-form-group input[type="date"]:focus {
    border-color: #3b82f6;
}

.modal-actions {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 20px;
}
</style>
@endsection

@section('content')

<div class="page-header">
    <div>
        <div class="page-title">📦 Riwayat Peminjaman</div>
        <div class="page-subtitle">Kelola semua peminjaman buku Anda</div>
    </div>
</div>

@forelse($peminjaman as $item)
@php
    $tanggalKembali = \Carbon\Carbon::parse($item->tanggal_kembali);
    $now = \Carbon\Carbon::now();
    $isOverdue = $now->gt($tanggalKembali) && $item->status != 'kembali';
    $daysOverdue = $isOverdue ? $now->diffInDays($tanggalKembali) : 0;
@endphp

<div class="loan-card">
    <div class="loan-card-header">
        <span class="loan-id"># Peminjaman {{ $item->id }}</span>
        @if($item->status == 'kembali')
            <span class="badge badge-success">✅ Dikembalikan</span>
        @elseif($item->status_peminjaman == 'ditolak')
            <span class="badge badge-danger">❌ Ditolak</span>
        @elseif($item->status_peminjaman == 'disetujui' && $item->status_pengembalian == 'diajukan')
            <span class="badge badge-purple">📤 Menunggu Konfirmasi Kembali</span>
        @elseif($item->status_peminjaman == 'disetujui' && $isOverdue)
            <span class="badge badge-danger">⚠️ Terlambat</span>
        @elseif($item->status_peminjaman == 'disetujui')
            <span class="badge badge-primary">📖 Dipinjam</span>
        @else
            <span class="badge badge-warning">⏳ Menunggu Konfirmasi</span>
        @endif
    </div>

    <div class="loan-card-body">
        @if($item->buku->cover)
            <img src="{{ asset('storage/' . $item->buku->cover) }}" class="book-cover" alt="{{ $item->buku->judul }}">
        @else
            <img src="https://via.placeholder.com/80x110/1e3a8a/ffffff?text=Buku" class="book-cover" alt="Cover">
        @endif

        <div class="book-details">
            <div class="book-title">{{ $item->buku->judul }}</div>
            <div class="book-author">{{ $item->buku->penulis }}</div>

            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Tanggal Pinjam</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tanggal Kembali</span>
                    <span class="info-value">
                        {{ $tanggalKembali->format('d M Y') }}
                        @if($isOverdue)
                            <span class="overdue-tag"> · Terlambat {{ $daysOverdue }} hari</span>
                        @endif
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">No. Telepon</span>
                    <span class="info-value">{{ $item->no_telepon }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status Pengembalian</span>
                    <span class="info-value">
                        @if($item->status == 'kembali') Sudah Kembali
                        @elseif($item->status_pengembalian == 'diajukan') Diajukan
                        @else Belum
                        @endif
                    </span>
                </div>
            </div>

            <div class="loan-actions">
                @if($item->status_peminjaman == 'ditolak')
                    <button type="button" class="btn btn-warning"
                        onclick="openAjukanUlangModal({{ $item->id }}, '{{ $item->tanggal_pinjam }}', '{{ $item->tanggal_kembali }}')">
                        🔄 Ajukan Ulang
                    </button>

                @elseif($item->status_peminjaman == 'disetujui')
                    <a href="{{ route('user.bukti', $item->id) }}" class="btn btn-primary" target="_blank">
                        🖨️ Cetak Bukti
                    </a>

                    @if($item->status == 'dipinjam' && $item->status_pengembalian == 'belum')
                        <form action="{{ route('user.kembalikan', $item->id) }}" method="POST"
                            onsubmit="return confirm('Ajukan pengembalian buku ini?')">
                            @csrf
                            <button type="submit" class="btn btn-success">📤 Ajukan Pengembalian</button>
                        </form>
                    @elseif($item->status_pengembalian == 'diajukan')
                        <button class="btn btn-disabled" disabled>⏳ Menunggu Konfirmasi</button>
                    @endif

                @elseif($item->status_peminjaman == 'pending')
                    <button class="btn btn-disabled" disabled>⏳ Menunggu Konfirmasi Petugas</button>
                @endif

                @if($item->status == 'kembali')
                    <a href="{{ route('user.riwayat.ulasan', $item->id) }}" class="btn btn-warning">
                        ⭐ Beri Ulasan
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@empty
<div class="empty-state">
    <div class="empty-icon">📭</div>
    <p class="empty-text">Belum ada riwayat peminjaman</p>
</div>
@endforelse

<!-- MODAL AJUKAN ULANG -->
<div class="modal-overlay" id="modalAjukanUlang" style="display:none;">
    <div class="modal-box">
        <div class="modal-icon">🔄</div>
        <h2 class="modal-title">Ajukan Ulang Peminjaman</h2>
        <p class="modal-desc">Atur ulang tanggal peminjaman dan pengembalian.</p>

        <form id="formAjukanUlang" method="POST" style="margin-top:20px; text-align:left;">
            @csrf
            <div class="modal-form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="inputTanggalPinjam" required>
            </div>
            <div class="modal-form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="inputTanggalKembali" required>
            </div>
            <div class="modal-actions">
                <button type="submit" class="btn btn-warning">🔄 Ajukan Ulang</button>
                <button type="button" class="btn btn-disabled"
                    onclick="document.getElementById('modalAjukanUlang').style.display='none'">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PEMINJAMAN DISETUJUI -->
@if(isset($notifikasiPeminjaman) && $notifikasiPeminjaman)
<div class="modal-overlay" id="modalPeminjaman">
    <div class="modal-box">
        <div class="modal-icon">🎉</div>
        <h2 class="modal-title">Peminjaman Disetujui!</h2>
        <p class="modal-desc">Peminjaman buku Anda telah disetujui oleh petugas.</p>
        <div class="modal-book">📚 {{ $notifikasiPeminjaman->buku->judul }}</div>
        <p class="modal-desc">
            Pinjam: <strong>{{ \Carbon\Carbon::parse($notifikasiPeminjaman->tanggal_pinjam)->format('d M Y') }}</strong> &nbsp;·&nbsp;
            Kembali: <strong>{{ \Carbon\Carbon::parse($notifikasiPeminjaman->tanggal_kembali)->format('d M Y') }}</strong>
        </p>
        <div class="modal-actions">
            <button class="btn btn-primary" onclick="document.getElementById('modalPeminjaman').style.display='none'">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif

<!-- MODAL PENGEMBALIAN DIKONFIRMASI -->
@if(isset($notifikasiPengembalian) && $notifikasiPengembalian)
<div class="modal-overlay" id="modalPengembalian">
    <div class="modal-box">
        <div class="modal-icon">✅</div>
        <h2 class="modal-title">Pengembalian Dikonfirmasi!</h2>
        <p class="modal-desc">Pengembalian buku Anda telah dikonfirmasi oleh petugas.</p>
        <div class="modal-book">📚 {{ $notifikasiPengembalian->buku->judul }}</div>
        <div class="modal-actions">
            <a href="{{ route('user.bukti', $notifikasiPengembalian->id) }}" class="btn btn-primary" target="_blank">
                🖨️ Cetak Bukti
            </a>
            <button class="btn btn-disabled" onclick="document.getElementById('modalPengembalian').style.display='none'">
                Tutup
            </button>
        </div>
    </div>
</div>
@endif

<script>
function openAjukanUlangModal(id, tanggalPinjam, tanggalKembali) {
    const baseUrl = "{{ url('user/ajukan-ulang') }}";
    document.getElementById('formAjukanUlang').action = baseUrl + '/' + id;
    document.getElementById('inputTanggalPinjam').value = tanggalPinjam;
    document.getElementById('inputTanggalKembali').value = tanggalKembali;
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('inputTanggalPinjam').min = today;
    document.getElementById('inputTanggalKembali').min = today;
    document.getElementById('modalAjukanUlang').style.display = 'flex';
}
</script>

@endsection

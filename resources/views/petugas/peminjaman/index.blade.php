<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Peminjaman - Petugas</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #87CEEB;
    min-height: 100vh;
    position: relative;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    margin-left: 280px;
    padding: 40px 20px;
    position: relative;
    z-index: 1;
}

/* PAGE HEADER */
.page-header {
    background: white;
    border-radius: 16px;
    padding: 25px 30px;
    margin-bottom: 25px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.page-title {
    font-size: 26px;
    font-weight: 700;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 10px;
}

.page-subtitle {
    font-size: 13px;
    color: #64748b;
    margin-top: 5px;
}

/* ALERT */
.alert {
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-size: 14px;
    font-weight: 500;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border-left: 4px solid #10b981;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border-left: 4px solid #ef4444;
}

/* TABLE CARD */
.table-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
    overflow: hidden;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}

thead {
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
}

th {
    padding: 16px 14px;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    color: white;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

th:nth-child(1) {
    width: 5%;
    text-align: center;
}

th:nth-child(2) {
    width: 15%;
}

th:nth-child(3) {
    width: 20%;
}

th:nth-child(4) {
    width: 12%;
}

th:nth-child(5) {
    width: 12%;
}

th:nth-child(6) {
    width: 14%;
    text-align: center;
}

th:nth-child(7) {
    width: 22%;
    text-align: center;
}

td {
    padding: 18px 14px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
    color: #475569;
    vertical-align: middle;
    word-wrap: break-word;
}

td:nth-child(1) {
    text-align: center;
    font-weight: 700;
    color: #1e293b;
}

td:nth-child(6) {
    text-align: center;
}

td:nth-child(7) {
    text-align: center;
}

tbody tr {
    transition: all 0.2s ease;
}

tbody tr:hover {
    background: #f8fafc;
}

tbody tr:last-child td {
    border-bottom: none;
}

/* STATUS BADGE */
.status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 16px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.status-disetujui {
    background: #d1fae5;
    color: #065f46;
}

.status-ditolak {
    background: #fee2e2;
    color: #991b1b;
}

.status-terlambat {
    background: #fee2e2;
    color: #991b1b;
}

.status-dikembalikan {
    background: #dbeafe;
    color: #1e40af;
}

.status-diajukan {
    background: #e0e7ff;
    color: #3730a3;
}

/* ACTION BUTTONS */
.action-buttons {
    display: flex;
    gap: 6px;
    justify-content: center;
    flex-wrap: nowrap;
}

.btn {
    padding: 7px 14px;
    border: none;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    color: white;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    white-space: nowrap;
}

.btn-approve {
    background: linear-gradient(135deg, #10b981, #059669);
}

.btn-approve:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(16, 185, 129, 0.3);
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(239, 68, 68, 0.3);
}

.btn-confirm {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}

.btn-confirm:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 12px rgba(59, 130, 246, 0.3);
}

.btn-disabled {
    background: #94a3b8;
    cursor: not-allowed;
    opacity: 0.6;
}

.btn-disabled:hover {
    transform: none;
    box-shadow: none;
}

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 60px 40px;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-text {
    font-size: 18px;
    color: #64748b;
    font-weight: 500;
}

/* INFO TEXT */
.info-text {
    font-size: 12px;
    color: #64748b;
    margin-top: 2px;
}

.book-title {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 3px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .container {
        margin-left: 0;
        padding: 20px 15px;
    }

    .page-header {
        padding: 20px 25px;
    }

    .page-title {
        font-size: 22px;
    }

    th, td {
        padding: 12px 10px;
        font-size: 12px;
    }

    .action-buttons {
        flex-direction: column;
    }

    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

</head>
<body>

@include('components.clouds')
@include('components.sidebar')

<div class="container">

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

    <div class="page-header">
        <h1 class="page-title">📖 Kelola Peminjaman</h1>
        <p class="page-subtitle">Kelola data peminjaman dan pengembalian buku</p>
    </div>

    <div class="table-card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div>{{ $p->nama_peminjam ?? ($p->user->name ?? 'User Dihapus') }}</div>
                            @if($p->no_telepon)
                                <div class="info-text">📱 {{ $p->no_telepon }}</div>
                            @endif
                        </td>
                        <td>
                            <div class="book-title">{{ $p->buku->judul ?? '-' }}</div>
                            <div class="info-text">{{ $p->buku->penulis ?? '-' }}</div>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                            @php
                                $tanggalKembali = \Carbon\Carbon::parse($p->tanggal_kembali);
                                $now = \Carbon\Carbon::now();
                                $isOverdue = $now->gt($tanggalKembali) && $p->status != 'kembali';
                                $daysOverdue = $isOverdue ? $now->diffInDays($tanggalKembali) : 0;
                            @endphp
                            @if($isOverdue)
                                <div class="info-text" style="color:#ef4444; font-weight:600;">
                                    ⚠️ Terlambat {{ $daysOverdue }} hari
                                </div>
                            @endif
                        </td>
                        <td>
                            @if($p->status == 'kembali')
                                <span class="status-badge status-dikembalikan">✓ Dikembalikan</span>
                            @elseif($p->status_peminjaman == 'pending')
                                <span class="status-badge status-pending">⏳ Menunggu Persetujuan</span>
                            @elseif($p->status_peminjaman == 'ditolak')
                                <span class="status-badge status-ditolak">❌ Ditolak</span>
                            @elseif($p->status_pengembalian == 'diajukan')
                                <span class="status-badge status-diajukan">📤 Diajukan Pengembalian</span>
                            @elseif($isOverdue)
                                <span class="status-badge status-terlambat">⚠ Terlambat</span>
                            @else
                                <span class="status-badge status-disetujui">📖 Dipinjam</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                @if($p->status_peminjaman == 'pending')
                                    <!-- Tombol Izinkan -->
                                    <form action="{{ route('petugas.peminjaman.konfirmasi-pinjam', $p->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Izinkan peminjaman ini?')">
                                        @csrf
                                        <button class="btn btn-approve">✓ Izinkan</button>
                                    </form>
                                    <!-- Tombol Tolak -->
                                    <form action="{{ route('petugas.peminjaman.tolak-pinjam', $p->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Tolak peminjaman ini?')">
                                        @csrf
                                        <button class="btn btn-reject">✗ Tolak</button>
                                    </form>
                                @elseif($p->status_pengembalian == 'diajukan')
                                    <!-- Tombol Konfirmasi Pengembalian -->
                                    <form action="{{ route('petugas.peminjaman.konfirmasi', $p->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Konfirmasi pengembalian buku ini?')">
                                        @csrf
                                        <button class="btn btn-confirm">✓ Konfirmasi</button>
                                    </form>
                                    <!-- Tombol Tolak Pengembalian -->
                                    <form action="{{ route('petugas.peminjaman.tolak-pengembalian', $p->id) }}" method="POST" style="margin:0;" onsubmit="return confirm('Tolak pengajuan pengembalian ini?')">
                                        @csrf
                                        <button class="btn btn-reject">✗ Tolak</button>
                                    </form>
                                @else
                                    @if($p->status == 'kembali')
                                        <span style="font-size:12px; color:#64748b;">— Selesai —</span>
                                    @elseif($p->status_peminjaman == 'ditolak')
                                        <span style="font-size:12px; color:#64748b;">— Ditolak —</span>
                                    @else
                                        <span style="font-size:12px; color:#64748b;">— Tidak Ada Aksi —</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <div class="empty-icon">📭</div>
                                <p class="empty-text">Belum ada data peminjaman</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Bukti Peminjaman #{{ $peminjaman->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 20px; background: white; }

        .bukti-container {
            max-width: 420px;
            margin: 0 auto;
            border: 2px solid #1e3a8a;
            border-radius: 10px;
            padding: 25px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 { font-size: 20px; color: #1e3a8a; margin-bottom: 4px; }
        .header p  { font-size: 12px; color: #64748b; }

        .info-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .info-label { width: 150px; font-weight: 600; color: #1e293b; }
        .info-value { flex: 1; color: #475569; }

        .divider { border-top: 1px dashed #cbd5e1; margin: 14px 0; }

        .status-box {
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            margin: 15px 0;
        }

        .status-box h3 { font-size: 15px; margin-bottom: 4px; }
        .status-box p  { font-size: 12px; }

        .status-kembali   { background: #d1fae5; border: 2px solid #10b981; color: #065f46; }
        .status-dipinjam  { background: #dbeafe; border: 2px solid #3b82f6; color: #1e40af; }
        .status-terlambat { background: #fee2e2; border: 2px solid #ef4444; color: #991b1b; }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #1e3a8a;
            font-size: 11px;
            color: #64748b;
            line-height: 1.8;
        }

        .print-btn {
            display: block;
            width: 100%;
            padding: 12px;
            background: #1e3a8a;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 15px;
        }

        .back-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background: #64748b;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            text-align: center;
            text-decoration: none;
        }

        @media print {
            .print-btn, .back-btn { display: none; }
            .bukti-container { max-width: 100%; }
        }
    </style>
</head>
<body>

<div class="bukti-container">
    <div class="header">
        <h1>📚 PAVILION LIBRARY</h1>
        <p>Bukti Peminjaman Buku — Admin</p>
    </div>

    <div class="info-row">
        <span class="info-label">No. Peminjaman</span>
        <span class="info-value">#{{ $peminjaman->id }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Nama Peminjam</span>
        <span class="info-value">{{ $peminjaman->nama_peminjam ?? ($peminjaman->user->name ?? '-') }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">No. Telepon</span>
        <span class="info-value">{{ $peminjaman->no_telepon ?? '-' }}</span>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="info-label">Judul Buku</span>
        <span class="info-value">{{ $peminjaman->buku->judul ?? '-' }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Penulis</span>
        <span class="info-value">{{ $peminjaman->buku->penulis ?? '-' }}</span>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="info-label">Tanggal Pinjam</span>
        <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</span>
    </div>
    <div class="info-row">
        <span class="info-label">Tanggal Kembali</span>
        <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</span>
    </div>

    @php
        $isOverdue = \Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($peminjaman->tanggal_kembali)) && $peminjaman->status != 'kembali';
    @endphp

    @if($peminjaman->status == 'kembali')
        <div class="status-box status-kembali">
            <h3>✅ BUKU TELAH DIKEMBALIKAN</h3>
            <p>Pengembalian telah dikonfirmasi</p>
        </div>
    @elseif($isOverdue)
        <div class="status-box status-terlambat">
            <h3>⚠️ TERLAMBAT DIKEMBALIKAN</h3>
            <p>Buku belum dikembalikan melewati batas waktu</p>
        </div>
    @else
        <div class="status-box status-dipinjam">
            <h3>📖 SEDANG DIPINJAM</h3>
            <p>Harap dikembalikan sebelum {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Dicetak oleh: Admin Pavilion Library</p>
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
        <p>Dokumen ini sah tanpa tanda tangan</p>
    </div>

    <button class="print-btn" onclick="window.print()">🖨️ Cetak</button>
    <a href="{{ route('peminjaman.index') }}" class="back-btn">← Kembali</a>
</div>

</body>
</html>

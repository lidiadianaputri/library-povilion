<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pengembalian Buku</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            padding: 20px;
            background: white;
        }

        .bukti-container {
            max-width: 400px;
            margin: 0 auto;
            border: 2px solid #1e3a8a;
            border-radius: 10px;
            padding: 20px;
            background: white;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 20px;
            color: #1e3a8a;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 12px;
            color: #64748b;
        }

        .info-row {
            display: flex;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .info-label {
            width: 140px;
            font-weight: 600;
            color: #1e293b;
        }

        .info-value {
            flex: 1;
            color: #475569;
        }

        .divider {
            border-top: 1px dashed #cbd5e1;
            margin: 15px 0;
        }

        .status-box {
            background: #d1fae5;
            border: 2px solid #10b981;
            border-radius: 8px;
            padding: 12px;
            text-align: center;
            margin: 15px 0;
        }

        .status-box h3 {
            color: #065f46;
            font-size: 16px;
            margin-bottom: 5px;
        }

        .status-box p {
            color: #047857;
            font-size: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px solid #1e3a8a;
            font-size: 11px;
            color: #64748b;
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

        .print-btn:hover {
            background: #1e40af;
        }

        @media print {
            body {
                padding: 0;
            }

            .bukti-container {
                border: 2px solid #1e3a8a;
                max-width: 100%;
            }

            .print-btn {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="bukti-container">
    <div class="header">
        <h1>📚 PAVILION LIBRARY</h1>
        <p>Bukti {{ $peminjaman->status == 'kembali' ? 'Pengembalian' : 'Peminjaman' }} Buku</p>
    </div>

    <div class="info-row">
        <span class="info-label">No. Peminjaman:</span>
        <span class="info-value">#{{ $peminjaman->id }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Nama Peminjam:</span>
        <span class="info-value">{{ $peminjaman->user->name ?? 'N/A' }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">No. Telepon:</span>
        <span class="info-value">{{ $peminjaman->no_telepon }}</span>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="info-label">Judul Buku:</span>
        <span class="info-value">{{ $peminjaman->buku->judul }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Penulis:</span>
        <span class="info-value">{{ $peminjaman->buku->penulis }}</span>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="info-label">Tanggal Pinjam:</span>
        <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</span>
    </div>

    <div class="info-row">
        <span class="info-label">Tanggal Kembali:</span>
        <span class="info-value">{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</span>
    </div>

    @if($peminjaman->status == 'kembali')
    <div class="info-row">
        <span class="info-label">Tanggal Dikembalikan:</span>
        <span class="info-value">{{ \Carbon\Carbon::now()->format('d M Y') }}</span>
    </div>
    @endif

    @if($peminjaman->status == 'kembali')
    <div class="status-box">
        <h3>✅ BUKU TELAH DIKEMBALIKAN</h3>
        <p>Terima kasih telah mengembalikan buku tepat waktu</p>
    </div>
    @else
    <div class="status-box" style="background: #dbeafe; border-color: #3b82f6;">
        <h3 style="color: #1e40af;">📖 BUKU SEDANG DIPINJAM</h3>
        <p style="color: #1e40af;">Harap kembalikan sebelum tanggal {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</p>
    </div>
    @endif

    <div class="footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
        <p>Dokumen ini sah tanpa tanda tangan</p>
    </div>

    <button class="print-btn" onclick="window.print()">🖨️ Cetak Bukti</button>
</div>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Pavilion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #1e3c72;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            color: #1e3c72;
            font-size: 24px;
        }
        .header .subtitle {
            margin-top: 5px;
            color: #666;
            font-size: 14px;
        }
        .filter-info {
            background: #f0f4f8;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            color: #1e3c72;
            font-weight: bold;
        }
        .total-info {
            margin-bottom: 15px;
            font-weight: bold;
            color: #333;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
            font-size: 13px;
        }
        th {
            background-color: #1e3c72;
            color: white;
            font-weight: bold;
        }
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-kembali {
            background: #d4edda;
            color: #155724;
        }
        .badge-pinjam {
            background: #fff3cd;
            color: #856404;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 12px;
            color: #666;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="header">
    <h2>📚 Laporan Peminjaman Buku</h2>
    <div class="subtitle">Pavilion Library</div>
</div>

@if(isset($tanggalAwal) && isset($tanggalAkhir) && $tanggalAwal && $tanggalAkhir)
<div class="filter-info">
    📅 Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->format('d F Y') }} - {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d F Y') }}
</div>
@else
<div class="filter-info">
    📅 Semua Data Peminjaman
</div>
@endif

<div class="total-info">
    Total Data: {{ $peminjaman->count() }} peminjaman
</div>

<table>
    <thead>
        <tr>
            <th style="width:5%;">No</th>
            <th style="width:20%;">Nama Peminjam</th>
            <th style="width:30%;">Nama Buku</th>
            <th style="width:15%;">Tanggal Pinjam</th>
            <th style="width:15%;">Tanggal Kembali</th>
            <th style="width:15%;">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjaman as $item)
        <tr>
            <td style="text-align:center;">{{ $loop->iteration }}</td>
            <td>{{ $item->nama_peminjam ?? ($item->user->name ?? 'User Dihapus') }}</td>
            <td>{{ $item->buku->judul }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}</td>
            <td style="text-align:center;">
                @if($item->status == 'kembali')
                    <span class="badge badge-kembali">Dikembalikan</span>
                @else
                    <span class="badge badge-pinjam">Dipinjam</span>
                @endif
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center; padding:30px; color:#999;">
                Tidak ada data peminjaman untuk periode yang dipilih
            </td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB
</div>

</body>
</html>

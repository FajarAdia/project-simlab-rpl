<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekapitulasi Peminjaman SIMLAB-RPL</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
            margin: 16px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #111827;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h2 {
            margin: 0 0 4px 0;
            font-size: 16px;
        }
        .header p {
            margin: 0;
            font-size: 11px;
            color: #4b5563;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #9ca3af;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 18px;
            font-size: 10px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN REKAPITULASI PEMINJAMAN PERANGKAT</h2>
        <p>SIMLAB-RPL v2 - Laboratorium Rekayasa Perangkat Lunak</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}
        @if ($statusFilter)
            &nbsp;|&nbsp; <strong>Filter Status:</strong> {{ $statusFilter }}
        @endif
        &nbsp;|&nbsp; <strong>Total Transaksi:</strong> {{ $peminjamans->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 35px;">No</th>
                <th style="width: 115px;">Kode TRX</th>
                <th>Peminjam (NIS/NIP)</th>
                <th>Nama Barang</th>
                <th style="width: 95px;">Kategori</th>
                <th class="text-center" style="width: 55px;">Jumlah</th>
                <th style="width: 85px;">Tgl Pinjam</th>
                <th style="width: 90px;">Rencana Kembali</th>
                <th style="width: 85px;">Kembali Aktual</th>
                <th style="width: 85px;">Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamans as $i => $pinjam)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $pinjam->kode_transaksi }}</td>
                    <td>{{ $pinjam->user->name ?? '-' }} ({{ $pinjam->user->nis_nip ?? '-' }})</td>
                    <td>{{ $pinjam->barang->nama_barang ?? '-' }}</td>
                    <td>{{ $pinjam->barang->kategori->nama_kategori ?? '-' }}</td>
                    <td class="text-center">{{ $pinjam->jumlah }}</td>
                    <td>{{ $pinjam->tanggal_pinjam }}</td>
                    <td>{{ $pinjam->tanggal_kembali_rencana }}</td>
                    <td>{{ $pinjam->tanggal_kembali_aktual ?? '-' }}</td>
                    <td>{{ $pinjam->status_transaksi }}</td>
                    <td>{{ $pinjam->catatan_laboran ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">Belum ada data transaksi peminjaman.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dihasilkan otomatis oleh sistem SIMLAB-RPL v2.
    </div>
</body>
</html>
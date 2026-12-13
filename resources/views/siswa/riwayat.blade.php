<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - SIMLAB-RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 sm:p-8">
    <div class="max-w-7xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Riwayat Peminjaman Saya</h1>
                <p class="text-sm text-gray-500">Pantau status pengajuan dan pengembalian perangkat laboratorium.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm font-semibold">Dashboard</a>
                <a href="{{ route('katalog.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-semibold">+ Ajukan Pinjam</a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-100 border border-emerald-400 text-emerald-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Perangkat</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Pinjam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Rencana Kembali</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tgl Kembali Aktual</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Catatan Laboran</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    @forelse ($peminjamans as $pinjam)
                        @php
                            $badgeClass = match($pinjam->status_transaksi) {
                                'Pending' => 'bg-amber-100 text-amber-800',
                                'Disetujui' => 'bg-emerald-100 text-emerald-800',
                                'Ditolak' => 'bg-rose-100 text-rose-800',
                                'Dikembalikan' => 'bg-sky-100 text-sky-800',
                                default => 'bg-gray-100 text-gray-800',
                            };
                        @endphp
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $pinjam->kode_transaksi }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-800">{{ $pinjam->barang->nama_barang ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $pinjam->jumlah }} unit</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $pinjam->tanggal_pinjam }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $pinjam->tanggal_kembali_rencana }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $pinjam->tanggal_kembali_aktual ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full {{ $badgeClass }}">
                                    {{ $pinjam->status_transaksi }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $pinjam->catatan_laboran ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-gray-500">Belum ada riwayat peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
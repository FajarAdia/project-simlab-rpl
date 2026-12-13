<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman - SIMLAB-RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 sm:p-8">
    <div class="max-w-7xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Kelola Peminjaman & Pengembalian Alat</h1>
                <p class="text-sm text-gray-500">Setujui atau tolak pengajuan siswa serta proses pengembalian perangkat.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm font-semibold">Dashboard</a>
                <a href="{{ route('barang.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-semibold">Master Barang</a>
                <a href="{{ route('admin.laporan.pdf', ['status' => request('status')]) }}" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700 text-sm font-semibold">
                    Cetak Laporan PDF
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 p-4 bg-emerald-100 border border-emerald-400 text-emerald-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-4 bg-rose-100 border border-rose-400 text-rose-800 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 p-4 bg-rose-100 border border-rose-400 text-rose-800 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Peminjam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Barang (Stok)</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jadwal</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi Laboran</th>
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
                        <tr class="align-top">
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-gray-900">{{ $pinjam->kode_transaksi }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-800">
                                <div>{{ $pinjam->user->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $pinjam->user->nis_nip ?? '' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-800">
                                <div>{{ $pinjam->barang->nama_barang ?? '-' }}</div>
                                <div class="text-xs text-gray-500">Stok saat ini: {{ $pinjam->barang->stok ?? 0 }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $pinjam->jumlah }} unit</td>
                            <td class="px-4 py-3 whitespace-nowrap text-xs text-gray-600">
                                <div>Pinjam: {{ $pinjam->tanggal_pinjam }}</div>
                                <div>Kembali: {{ $pinjam->tanggal_kembali_rencana }}</div>
                                @if ($pinjam->tanggal_kembali_aktual)
                                    <div class="text-sky-700 font-medium">Aktual: {{ $pinjam->tanggal_kembali_aktual }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 inline-flex text-xs font-semibold rounded-full {{ $badgeClass }}">
                                    {{ $pinjam->status_transaksi }}
                                </span>
                                @if ($pinjam->catatan_laboran)
                                    <div class="text-xs text-gray-500 mt-1 max-w-xs">{{ $pinjam->catatan_laboran }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs space-y-2 min-w-[240px]">
                                @if ($pinjam->status_transaksi === 'Pending')
                                    <form action="{{ route('admin.peminjaman.approve', $pinjam->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="w-full bg-emerald-600 text-white px-3 py-1.5 rounded hover:bg-emerald-700 font-semibold">
                                            Setujui
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.peminjaman.reject', $pinjam->id) }}" method="POST" class="space-y-1.5 bg-gray-50 p-2 rounded border">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="catatan_laboran" placeholder="Alasan penolakan..." required class="w-full border border-gray-300 rounded px-2 py-1 text-xs">
                                        <button type="submit" class="w-full bg-rose-600 text-white px-3 py-1.5 rounded hover:bg-rose-700 font-semibold">
                                            Tolak
                                        </button>
                                    </form>
                                @elseif ($pinjam->status_transaksi === 'Disetujui')
                                    <form action="{{ route('admin.peminjaman.return', $pinjam->id) }}" method="POST" class="space-y-1.5 bg-gray-50 p-2 rounded border">
                                        @csrf
                                        @method('PATCH')
                                        <select name="kondisi" class="w-full border border-gray-300 rounded px-2 py-1 text-xs">
                                            <option value="">-- Kondisi Tetap ({{ $pinjam->barang->kondisi ?? '-' }}) --</option>
                                            <option value="Baik">Baik</option>
                                            <option value="Rusak Ringan">Rusak Ringan</option>
                                            <option value="Rusak Berat">Rusak Berat</option>
                                        </select>
                                        <input type="text" name="catatan_laboran" placeholder="Catatan pengembalian (opsional)" class="w-full border border-gray-300 rounded px-2 py-1 text-xs">
                                        <button type="submit" class="w-full bg-sky-600 text-white px-3 py-1.5 rounded hover:bg-sky-700 font-semibold">
                                            Kembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada data pengajuan peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
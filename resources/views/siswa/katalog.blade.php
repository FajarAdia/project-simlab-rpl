<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Perangkat - SIMLAB-RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 sm:p-8">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white p-6 rounded-lg shadow-md mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Katalog Perangkat Lab RPL</h1>
                <p class="text-sm text-gray-500">Cari alat, cek ketersediaan stok, dan ajukan peminjaman.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('dashboard') }}" class="bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 text-sm font-semibold">Dashboard</a>
                <a href="{{ route('peminjaman.riwayat') }}" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 text-sm font-semibold">Riwayat Pinjam</a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-emerald-100 border border-emerald-400 text-emerald-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 bg-rose-100 border border-rose-400 text-rose-800 rounded">
                <p class="font-semibold mb-1">Pengajuan gagal divalidasi:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('katalog.index') }}" method="GET" class="bg-white p-4 rounded-lg shadow-md mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Cari Nama / Kode Alat</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="Contoh: Multimeter, Arduino..." class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Filter Kategori</label>
                <select name="kategori_id" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ (string) $kategoriId === (string) $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-semibold">Cari & Filter</button>
                <a href="{{ route('katalog.index') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded hover:bg-gray-200 text-sm font-semibold border">Reset</a>
            </div>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($barangs as $barang)
                <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col justify-between border border-gray-100">
                    <div>
                        @if ($barang->foto)
                            <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}" class="h-44 w-full object-cover">
                        @else
                            <div class="h-44 w-full bg-gray-100 text-gray-400 flex items-center justify-center text-sm">
                                Tidak Ada Foto
                            </div>
                        @endif

                        <div class="p-5">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-sky-100 text-sky-800">
                                    {{ $barang->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>
                                <span class="text-xs text-gray-500">{{ $barang->kode_barang }}</span>
                            </div>

                            <h3 class="text-lg font-bold text-gray-800 mb-1">{{ $barang->nama_barang }}</h3>
                            <p class="text-sm text-gray-600 mb-3">{{ $barang->spesifikasi ?: 'Tidak ada catatan spesifikasi.' }}</p>

                            <div class="flex items-center justify-between text-sm border-t pt-3 mb-4">
                                <span class="text-gray-600">Sisa Stok:</span>
                                <span class="font-bold {{ $barang->stok > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                    {{ $barang->stok }} unit
                                </span>
                            </div>

                            @if ($barang->stok === 0)
                                <button type="button" disabled class="w-full bg-gray-300 text-gray-500 py-2 px-4 rounded font-semibold text-sm cursor-not-allowed">
                                    Stok Habis (Ajukan Pinjam)
                                </button>
                            @else
                                <form action="{{ route('peminjaman.store') }}" method="POST" class="space-y-3 bg-gray-50 p-3 rounded border">
                                    @csrf
                                    <input type="hidden" name="barang_id" value="{{ $barang->id }}">

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Pinjam (Maks. {{ $barang->stok }})</label>
                                        <input type="number" name="jumlah" min="1" max="{{ $barang->stok }}" value="{{ old('barang_id') == $barang->id ? old('jumlah', 1) : 1 }}" required class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-sm">
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tgl Pinjam</label>
                                            <input type="date" name="tanggal_pinjam" min="{{ now()->toDateString() }}" value="{{ old('barang_id') == $barang->id ? old('tanggal_pinjam', now()->toDateString()) : now()->toDateString() }}" required class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">Rencana Kembali</label>
                                            <input type="date" name="tanggal_kembali_rencana" min="{{ now()->toDateString() }}" value="{{ old('barang_id') == $barang->id ? old('tanggal_kembali_rencana') : '' }}" required class="w-full border border-gray-300 rounded px-2 py-1.5 text-xs">
                                        </div>
                                    </div>

                                    <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 font-semibold text-sm">
                                        Ajukan Pinjam
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 rounded-lg shadow-md text-center text-gray-500">
                    Tidak ada perangkat yang sesuai dengan pencarian atau filter.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $barangs->links() }}
        </div>
    </div>
</body>
</html>
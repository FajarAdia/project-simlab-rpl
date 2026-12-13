<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard SIMLAB-RPL') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">
                    Selamat datang, {{ Auth::user()->name }}
                </h3>
                <p class="text-sm text-gray-600 mt-1">
                    Role: <span class="font-semibold uppercase text-gray-800">{{ Auth::user()->role }}</span>
                    @if (Auth::user()->nis_nip)
                        &bull; NIS/NIP: <span class="font-semibold text-gray-800">{{ Auth::user()->nis_nip }}</span>
                    @endif
                </p>
            </div>

            @if (Auth::user()->role === 'laboran')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">
                    <a href="{{ route('barang.index') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-blue-500 transition">
                        <div class="text-xs font-semibold uppercase tracking-wide text-blue-600 mb-1">Inventaris</div>
                        <h4 class="text-base font-bold text-gray-800">Master Barang</h4>
                        <p class="text-sm text-gray-500 mt-1">Kelola data alat, stok, kondisi, dan foto perangkat.</p>
                        <span class="inline-block mt-4 text-xs font-semibold text-blue-600">Buka /barang &rarr;</span>
                    </a>

                    <a href="{{ route('admin.peminjaman.index') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-emerald-500 transition">
                        <div class="text-xs font-semibold uppercase tracking-wide text-emerald-600 mb-1">Transaksi</div>
                        <h4 class="text-base font-bold text-gray-800">Kelola Peminjaman</h4>
                        <p class="text-sm text-gray-500 mt-1">Setujui, tolak, dan proses pengembalian alat lab.</p>
                        <span class="inline-block mt-4 text-xs font-semibold text-emerald-600">Buka /admin/peminjaman &rarr;</span>
                    </a>

                    <a href="{{ route('admin.laporan.pdf') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-indigo-500 transition">
                        <div class="text-xs font-semibold uppercase tracking-wide text-indigo-600 mb-1">Pelaporan</div>
                        <h4 class="text-base font-bold text-gray-800">Cetak Laporan PDF</h4>
                        <p class="text-sm text-gray-500 mt-1">Unduh laporan rekapitulasi peminjaman perangkat.</p>
                        <span class="inline-block mt-4 text-xs font-semibold text-indigo-600">Unduh PDF &rarr;</span>
                    </a>
                </div>
            @elseif (Auth::user()->role === 'siswa')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">
                    <a href="{{ route('katalog.index') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-blue-500 transition">
                        <div class="text-xs font-semibold uppercase tracking-wide text-blue-600 mb-1">Peminjaman</div>
                        <h4 class="text-base font-bold text-gray-800">Katalog Perangkat</h4>
                        <p class="text-sm text-gray-500 mt-1">Cari alat, filter kategori, dan ajukan peminjaman.</p>
                        <span class="inline-block mt-4 text-xs font-semibold text-blue-600">Buka /katalog &rarr;</span>
                    </a>

                    <a href="{{ route('peminjaman.riwayat') }}" class="block bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-indigo-500 transition">
                        <div class="text-xs font-semibold uppercase tracking-wide text-indigo-600 mb-1">Status</div>
                        <h4 class="text-base font-bold text-gray-800">Riwayat Pinjam</h4>
                        <p class="text-sm text-gray-500 mt-1">Pantau status pengajuan dan pengembalian alat kamu.</p>
                        <span class="inline-block mt-4 text-xs font-semibold text-indigo-600">Buka /riwayat-pinjam &rarr;</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
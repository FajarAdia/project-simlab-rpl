<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with(['user', 'barang.kategori'])
            ->latest()
            ->get();

        return view('admin.peminjaman', compact('peminjamans'));
    }

    public function approve($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $peminjaman = Peminjaman::lockForUpdate()->findOrFail($id);
                $barang = Barang::lockForUpdate()->findOrFail($peminjaman->barang_id);

                if ($peminjaman->status_transaksi !== 'Pending') {
                    throw new \RuntimeException('Hanya pengajuan berstatus Pending yang dapat disetujui.');
                }

                if ($barang->stok < $peminjaman->jumlah) {
                    throw new \RuntimeException('Stok barang tidak mencukupi untuk menyetujui pengajuan ini.');
                }

                $barang->stok = $barang->stok - $peminjaman->jumlah;
                if ($barang->stok === 0) {
                    $barang->status = 'Dipinjam';
                }
                $barang->save();

                $peminjaman->status_transaksi = 'Disetujui';
                $peminjaman->save();
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.peminjaman.index')->with('error', $e->getMessage());
        }

        return redirect()->route('admin.peminjaman.index')->with('success', 'Pengajuan peminjaman disetujui dan stok barang diperbarui.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'catatan_laboran' => 'required|string|max:500',
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status_transaksi !== 'Pending') {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Hanya pengajuan berstatus Pending yang dapat ditolak.');
        }

        $peminjaman->update([
            'status_transaksi' => 'Ditolak',
            'catatan_laboran' => $request->input('catatan_laboran'),
        ]);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Pengajuan peminjaman telah ditolak.');
    }

    public function returnItem(Request $request, $id)
    {
        $request->validate([
            'kondisi' => 'nullable|in:Baik,Rusak Ringan,Rusak Berat',
            'catatan_laboran' => 'nullable|string|max:500',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $peminjaman = Peminjaman::lockForUpdate()->findOrFail($id);
                $barang = Barang::lockForUpdate()->findOrFail($peminjaman->barang_id);

                if ($peminjaman->status_transaksi !== 'Disetujui') {
                    throw new \RuntimeException('Hanya transaksi berstatus Disetujui yang dapat diproses pengembaliannya.');
                }

                $barang->stok = $barang->stok + $peminjaman->jumlah;
                if ($request->filled('kondisi')) {
                    $barang->kondisi = $request->input('kondisi');
                }
                if ($barang->stok > 0 && $barang->status === 'Dipinjam') {
                    $barang->status = 'Tersedia';
                }
                $barang->save();

                $peminjaman->status_transaksi = 'Dikembalikan';
                $peminjaman->tanggal_kembali_aktual = now()->toDateString();
                if ($request->filled('catatan_laboran')) {
                    $peminjaman->catatan_laboran = $request->input('catatan_laboran');
                }
                $peminjaman->save();
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.peminjaman.index')->with('error', $e->getMessage());
        }

        return redirect()->route('admin.peminjaman.index')->with('success', 'Pengembalian barang berhasil diproses dan stok telah ditambahkan kembali.');
    }
}
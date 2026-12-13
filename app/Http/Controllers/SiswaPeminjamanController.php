<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('barang.kategori')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('siswa.riwayat', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
        ]);

        $barang = Barang::findOrFail($request->input('barang_id'));

        $request->validate([
            'jumlah' => 'required|integer|min:1|max:' . $barang->stok,
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $tanggalKode = now()->format('Ymd');
        $urutan = Peminjaman::whereDate('created_at', now()->toDateString())->count() + 1;
        $kodeTransaksi = 'TRX-' . $tanggalKode . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

        while (Peminjaman::where('kode_transaksi', $kodeTransaksi)->exists()) {
            $urutan++;
            $kodeTransaksi = 'TRX-' . $tanggalKode . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);
        }

        Peminjaman::create([
            'kode_transaksi' => $kodeTransaksi,
            'user_id' => Auth::id(),
            'barang_id' => $barang->id,
            'jumlah' => $request->input('jumlah'),
            'tanggal_pinjam' => $request->input('tanggal_pinjam'),
            'tanggal_kembali_rencana' => $request->input('tanggal_kembali_rencana'),
            'status_transaksi' => 'Pending',
        ]);

        return redirect()->route('peminjaman.riwayat')->with('success', 'Pengajuan peminjaman berhasil dikirim dan menunggu persetujuan laboran.');
    }
}
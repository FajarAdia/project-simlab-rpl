<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function cetakPdf(Request $request)
    {
        $status = $request->input('status');

        $peminjamans = Peminjaman::with(['user', 'barang.kategori'])
            ->when($status, function ($query, $status) {
                $query->where('status_transaksi', $status);
            })
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.laporan-pdf', [
            'peminjamans' => $peminjamans,
            'statusFilter' => $status,
            'tanggalCetak' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-peminjaman-simlab-rpl-' . now()->format('Ymd') . '.pdf');
    }
}
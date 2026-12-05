<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use Illuminate\Http\Request;

class AdminTransaksiController extends Controller
{
    // Menampilkan halaman riwayat transaksi pembayaran dengan statistik, filter status, dan pencarian
    public function index(Request $request)
    {
        // Hitung jumlah kos menunggu verifikasi untuk badge sidebar
        $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();

        // Hitung statistik ringkasan transaksi di seluruh platform
        $totalTransaksi = Booking::count();
        $transaksiBerhasil = Booking::whereIn('status_pembayaran', ['berhasil', 'lunas', 'settlement', 'capture'])->count();
        $totalPendapatan = Booking::whereIn('status_pembayaran', ['berhasil', 'lunas', 'settlement', 'capture'])->sum('total_harga');

        $query = Booking::with(['kos.pemilik', 'pencari'])->latest();

        // Filter berdasarkan tab status pembayaran
        $status = $request->input('status', 'semua');
        if ($status === 'lunas' || $status === 'berhasil') {
            $query->whereIn('status_pembayaran', ['berhasil', 'lunas', 'settlement', 'capture']);
        } elseif ($status === 'menunggu') {
            $query->whereIn('status_pembayaran', ['menunggu_pembayaran', 'menunggu', 'pending']);
        } elseif ($status === 'gagal') {
            $query->whereIn('status_pembayaran', ['gagal', 'kedaluwarsa', 'expire', 'deny', 'cancel']);
        }

        // Filter kata kunci berdasarkan order_id, nama kos, atau nama pencari
        $cari = $request->input('cari', $request->input('q', ''));
        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('midtrans_order_id', 'like', "%{$cari}%")
                    ->orWhereHas('kos', function ($subKos) use ($cari) {
                        $subKos->where('nama_kos', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('pencari', function ($subPencari) use ($cari) {
                        $subPencari->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        $transaksiList = $query->paginate(10)->withQueryString();

        return view('admin.transaksi.index', compact(
            'transaksiList',
            'kosMenunggu',
            'totalTransaksi',
            'transaksiBerhasil',
            'totalPendapatan',
            'status',
            'cari'
        ));
    }
}

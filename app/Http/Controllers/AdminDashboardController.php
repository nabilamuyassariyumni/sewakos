<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    // Menyiapkan data statistik, grafik, pengajuan kos terbaru, dan booking terakhir untuk dashboard admin
    public function index(Request $request)
    {
        // Hitung metrik utama pada 4 kartu KPI
        $totalPengguna = User::count();
        $totalKos = Kos::count();
        $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();
        $kosDisetujui = Kos::where('status_verifikasi', 'disetujui')->count();
        $kosDitolak = Kos::where('status_verifikasi', 'ditolak')->count();
        $totalBooking = Booking::count();

        // Ambil daftar pengajuan kos terbaru untuk panel kiri bawah
        $pengajuanTerbaru = Kos::with('pemilik')
            ->latest()
            ->take(4)
            ->get();

        // Ambil daftar booking terbaru beserta relasi pencari dan kos untuk panel kanan bawah
        $bookingTerakhir = Booking::with(['pencari', 'kos'])
            ->latest()
            ->take(4)
            ->get();

        // Hitung distribusi kategori kos aktif/terverifikasi untuk donut chart
        $kosUntukDistribusi = Kos::where('status_verifikasi', 'disetujui')->get();
        if ($kosUntukDistribusi->isEmpty()) {
            $kosUntukDistribusi = Kos::all();
        }
        $totalDistribusiKos = max(1, $kosUntukDistribusi->count());

        $kategoriCounts = [
            'Kos Campur' => $kosUntukDistribusi->filter(fn($k) => stripos((string) $k->kategori, 'campur') !== false)->count(),
            'Kos Putri' => $kosUntukDistribusi->filter(fn($k) => stripos((string) $k->kategori, 'putri') !== false)->count(),
            'Kos Putra' => $kosUntukDistribusi->filter(fn($k) => stripos((string) $k->kategori, 'putra') !== false)->count(),
        ];
        $lainnyaCount = max(0, $kosUntukDistribusi->count() - array_sum($kategoriCounts));
        $kategoriCounts['Eksklusif / Lainnya'] = $lainnyaCount;

        $distribusiProperti = [];
        foreach ($kategoriCounts as $label => $jumlah) {
            $distribusiProperti[] = [
                'label' => $label,
                'jumlah' => $jumlah,
                'persen' => round(($jumlah / $totalDistribusiKos) * 100),
            ];
        }

        // Susun data tren bulanan booking untuk line chart sesuai rentang (6m, 12m, all)
        $rentang = $request->get('rentang', '6m');
        $jumlahBulan = match ($rentang) {
            '12m' => 12,
            'all' => 6,
            default => 6,
        };

        $trenLabels = [];
        $trenValues = [];
        for ($i = $jumlahBulan - 1; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $trenLabels[] = $bulan->locale('id')->translatedFormat('M');
            $trenValues[] = Booking::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->count();
        }

        // Hitung jumlah notifikasi admin yang belum dibaca
        /** @var User $admin */
        $admin = Auth::user();
        $jumlahNotifikasiBelumDibaca = $admin ? $admin->unreadNotifications()->count() : 0;

        return view('admin.dashboard-admin', compact(
            'totalPengguna',
            'totalKos',
            'kosMenunggu',
            'kosDisetujui',
            'kosDitolak',
            'totalBooking',
            'pengajuanTerbaru',
            'bookingTerakhir',
            'distribusiProperti',
            'trenLabels',
            'trenValues',
            'rentang',
            'jumlahNotifikasiBelumDibaca'
        ));
    }
}

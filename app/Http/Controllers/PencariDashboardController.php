<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PencariDashboardController extends Controller
{
    // Menampilkan halaman utama Pencari (Pencarian Kos)
    public function index(Request $request)
    {
        // Pastikan hanya pencari yang bisa akses
        if (Auth::user()->role !== 'pencari') {
            return redirect()->route('dashboard');
        }

        // Validasi input
        $request->validate([
            'harga_min' => 'nullable|numeric|min:0',
            'harga_max' => 'nullable|numeric|min:0',
        ]);

        // 1. QUERY UTAMA: Hanya kos disetujui + hitung booking lunas
        $query = Kos::query()
            ->where('status_verifikasi', 'disetujui')
            ->withCount(['bookings' => function ($q) {
                $q->where('status_pembayaran', 'berhasil');
            }]);

        // 2. Filter Keyword
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kos', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%");
            });
        }

        // 3. Filter Kategori (Multi-select)
        if ($request->filled('kategori') && is_array($request->kategori)) {
            $query->whereIn('kategori', $request->kategori);
        }

        // 4. Filter Harga Min & Max
        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        // 5. Filter Fasilitas (Multiple)
        if ($request->filled('fasilitas') && is_array($request->fasilitas)) {
            foreach ($request->fasilitas as $fas) {
                $query->where('fasilitas', 'like', "%{$fas}%");
            }
        }

        // 6. Filter Ketersediaan
        if ($request->boolean('tersedia')) {
            $query->where('tersedia', true);
        }

        // 7. Sorting
        $sort = $request->query('sort', 'terbaru');
        if ($sort === 'termurah') {
            $query->orderBy('harga', 'asc');
        } elseif ($sort === 'termahal') {
            $query->orderBy('harga', 'desc');
        } else {
            $query->latest();
        }

        // 8. Pagination
        $kos = $query->paginate(9)->withQueryString();

        return view('dashboard-pencari', compact('kos'));
    }

    // Menampilkan rekomendasi pencarian (Autocomplete)
    public function rekomendasi(Request $request)
    {
        $keyword = $request->input('keyword');

        if (!$keyword) {
            return response()->json([]);
        }

        $rekomendasi = Kos::query()
            ->where('status_verifikasi', 'disetujui')
            ->where(function ($query) use ($keyword) {
                $query->where('nama_kos', 'like', "%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%");
            })
            ->select('nama_kos')
            ->distinct()
            ->limit(5)
            ->pluck('nama_kos');

        return response()->json($rekomendasi);
    }
}

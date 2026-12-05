<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class AdminVerifikasiKosController extends Controller
{
    // Menampilkan daftar pengajuan kos untuk diverifikasi dengan filter pencarian, kategori, dan status
    public function index(Request $request)
    {
        // Hitung jumlah kos menunggu untuk badge sidebar
        $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();

        $query = Kos::with('pemilik')->latest();

        // Filter kata kunci nama kos, alamat, atau nama pemilik
        if ($request->filled('cari')) {
            $cari = $request->input('cari');
            $query->where(function ($q) use ($cari) {
                $q->where('nama_kos', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%")
                    ->orWhereHas('pemilik', function ($sub) use ($cari) {
                        $sub->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter kategori kos jika dipilih selain "semua"
        if ($request->filled('kategori') && $request->input('kategori') !== 'semua') {
            $query->where('kategori', $request->input('kategori'));
        }

        // Filter status verifikasi (default "menunggu" jika tidak dikirim)
        $status = $request->input('status', 'menunggu');
        if ($status !== 'semua' && in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status_verifikasi', $status);
        }

        $kosList = $query->paginate(6)->withQueryString();

        return view('admin.kos.daftar-verifikasi', compact(
            'kosList',
            'kosMenunggu',
            'status'
        ));
    }

    // Menampilkan seluruh data kos di platform untuk dikelola Admin dengan filter status dan pencarian
    public function semuaKos(Request $request)
    {
        // Hitung jumlah kos berstatus menunggu untuk badge pada sidebar
        $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();

        $query = Kos::with('pemilik')->latest();

        // Filter berdasarkan status verifikasi jika dipilih selain "semua"
        $status = $request->input('status', 'semua');
        if (in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $query->where('status_verifikasi', $status);
        }

        // Filter kata kunci pencarian pada nama kos, alamat, atau nama pemilik
        $keyword = $request->input('cari', $request->input('q', ''));
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kos', 'like', "\%{$keyword}%")
                    ->orWhere('alamat', 'like', "%{$keyword}%")
                    ->orWhereHas('pemilik', function ($sub) use ($keyword) {
                        $sub->where('name', 'like', "\%{$keyword}%");
                    });
            });
        }

        $kosList = $query->paginate(10)->withQueryString();

        return view('admin.kos.semua-kos', compact(
            'kosList',
            'kosMenunggu',
            'status',
            'keyword'
        ));
    }

    // Menampilkan detail kos
    public function show($id)
    {
        $kos = Kos::with('pemilik')->findOrFail($id);
        return view('admin.kos.detail-verifikasi', compact('kos'));
    }

    // Menyetujui atau menolak pengajuan kos
    public function update(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:disetujui,ditolak',
        ]);

        $kos = Kos::findOrFail($id);
        $kos->status_verifikasi = $request->status_verifikasi;
        $kos->save();

        return redirect()
            ->route('admin.kos.index')
            ->with(
                'success',
                'Status kos berhasil diubah menjadi ' . $kos->status_verifikasi
            );
    }

    // Menampilkan halaman detail kos tersendiri untuk Admin (berbeda dari halaman verifikasi)
    public function detail($id)
    {
        // Hitung jumlah kos menunggu verifikasi untuk badge pada sidebar
        $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();

        // Ambil data kos beserta relasi pemiliknya
        $kos = Kos::with('pemilik')->findOrFail($id);

        // Hitung ringkasan booking terkait kos ini
        $totalBookingKos = \App\Models\Booking::where('kos_id', $kos->id)->count();
        $bookingAktifKos = \App\Models\Booking::where('kos_id', $kos->id)
            ->where('status', 'disetujui')
            ->count();

        return view('admin.kos.detail', compact(
            'kos',
            'kosMenunggu',
            'totalBookingKos',
            'bookingAktifKos'
        ));
    }
}

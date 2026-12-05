<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    // Menampilkan daftar pengguna terdaftar dengan filter role, pencarian, dan jumlah per role
    public function index(Request $request)
    {
        // Hitung jumlah kos menunggu verifikasi untuk badge pada sidebar admin
        $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();

        // Hitung jumlah pengguna per role untuk badge pada tombol tab filter
        $semuaCount = User::count();
        $pencariCount = User::where('role', 'pencari')->count();
        $pemilikCount = User::where('role', 'pemilik')->count();
        $adminCount = User::where('role', 'admin')->count();

        $query = User::query()->latest();

        // Filter berdasarkan role jika dipilih selain "semua"
        $role = $request->input('role', 'semua');
        if (in_array($role, ['pencari', 'pemilik', 'admin'], true)) {
            $query->where('role', $role);
        }

        // Filter pencarian berdasarkan nama atau email pengguna
        $cari = $request->input('cari', $request->input('q', ''));
        if (!empty($cari)) {
            $query->where(function ($q) use ($cari) {
                $q->where('name', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%");
            });
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.user.index', compact(
            'users',
            'kosMenunggu',
            'semuaCount',
            'pencariCount',
            'pemilikCount',
            'adminCount',
            'role',
            'cari'
        ));
    }

    // Menampilkan halaman detail informasi pengguna (profil, kos milik pemilik, atau booking pencari)
    public function show(User $user)
    {
        // Hitung jumlah kos menunggu verifikasi untuk badge sidebar
        $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();

        // Ambil daftar kos jika pengguna berperan sebagai pemilik
        $kosMilikUser = collect();
        if ($user->role === 'pemilik') {
            $kosMilikUser = Kos::where('user_id', $user->id)->latest()->get();
        }

        // Ambil riwayat booking jika pengguna berperan sebagai pencari
        $bookingPencari = collect();
        if ($user->role === 'pencari') {
            $bookingPencari = Booking::with('kos')
                ->where('pencari_id', $user->id)
                ->latest()
                ->get();
        }

        return view('admin.user.show', compact(
            'user',
            'kosMenunggu',
            'kosMilikUser',
            'bookingPencari'
        ));
    }
}

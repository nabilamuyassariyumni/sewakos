<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Ambil kos favorit user
        $favorit = $user->favorit()->latest()->paginate(9);

        // 2. Ambil rekomendasi kos
        $rekomendasi = Kos::where('status_verifikasi', 'disetujui')
            ->whereNotIn('id', $favorit->pluck('id'))
            ->inRandomOrder()
            ->take(2)
            ->get();

        return view('pencari.favorit', compact('favorit', 'rekomendasi'));
    }

    public function toggle(Kos $kos)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $cek = $user->favorit()->where('kos_id', $kos->id)->exists();

        if ($cek) {
            $user->favorit()->detach($kos->id);
            $status = 'dihapus dari';
        } else {
            $user->favorit()->attach($kos->id);
            $status = 'ditambahkan ke';
        }

        return back()->with('success', "Kos berhasil {$status} favorit.");
    }
}

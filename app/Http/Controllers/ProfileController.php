<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Kos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman form profil dan menyertakan jumlah antrean kos bila dibuka oleh Admin.
     */
    public function edit(Request $request): View
    {
        $kosMenunggu = 0;

        // Hitung jumlah kos menunggu verifikasi untuk badge sidebar jika user adalah admin
        if ($request->user()?->role === 'admin') {
            $kosMenunggu = Kos::where('status_verifikasi', 'menunggu')->count();
        }

        return view('profile.edit', [
            'user' => $request->user(),
            'kosMenunggu' => $kosMenunggu,
        ]);
    }

    /**
     * Memperbarui informasi profil (nama dan email) pengguna yang sedang login.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        // Reset status verifikasi email jika alamat email diubah
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Menghapus akun pengguna setelah validasi kata sandi saat ini.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

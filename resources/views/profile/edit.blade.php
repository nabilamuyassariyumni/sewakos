@php($currentRole = auth()->user()?->role)

@if ($currentRole === 'admin')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil Admin - SewaKos</title>

    <!-- Font dan ikon -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS profil admin -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/profile-admin.css') }}">
</head>

<body class="admin-body">
    <div class="admin-layout">
        <!-- Sidebar terpisah khusus Admin -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar -->
            <header class="admin-topbar">
                <form action="{{ route('admin.kos.semua') }}" method="GET" class="admin-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" placeholder="Cari kos, transaksi, pemilik...">
                </form>

                <div class="admin-topbar-right">
                    <span class="admin-date-text">
                        <i class="fa-regular fa-calendar"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}
                    </span>

                    <a href="{{ route('admin.notifikasi.index') }}" class="admin-icon-btn" title="Notifikasi">
                        <i class="fa-regular fa-bell"></i>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="admin-icon-btn" title="Profil Admin">
                        <i class="fa-regular fa-user"></i>
                    </a>
                </div>
            </header>

            <main class="admin-profile-content">
                <div class="admin-profile-header">
                    <h1>Pengaturan Profil</h1>
                    <p>Kelola informasi akun, kata sandi, dan pengaturan profil Admin SewaKos.</p>
                </div>

                <section class="admin-profile-card">
                    <div class="profile-partial-wrap">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </section>

                <section class="admin-profile-card">
                    <div class="profile-partial-wrap">
                        @include('profile.partials.update-password-form')
                    </div>
                </section>

                <section class="admin-profile-card">
                    <div class="profile-partial-wrap">
                        @include('profile.partials.delete-user-form')
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>

</html>
@elseif ($currentRole === 'pemilik')
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil Pemilik - SewaKos</title>

    <!-- Font dan ikon -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS profil pemilik -->
    <link rel="stylesheet" href="{{ asset('css/pemilik/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pemilik/profile-pemilik.css') }}">
</head>

<body class="pemilik-body">
    <div class="pemilik-layout">
        <!-- Sidebar terpisah khusus Pemilik Kos -->
        @include('pemilik.components.sidebar')

        <div class="pemilik-main-wrap">
            <!-- Topbar Pemilik -->
            <header class="pemilik-topbar">
                <span class="pemilik-topbar-title">Panel Pemilik Kos</span>

                <div class="pemilik-topbar-right">
                    <span class="pemilik-date-text">
                        <i class="fa-regular fa-calendar"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}
                    </span>

                    <a href="{{ route('profile.edit') }}" class="pemilik-icon-btn" title="Profil Pemilik">
                        <i class="fa-regular fa-user"></i>
                    </a>
                </div>
            </header>

            <main class="pemilik-profile-content">
                <!-- Header halaman profil pemilik -->
                <div class="pemilik-profile-header">
                    <h1>Pengaturan Profil</h1>
                    <p>Perbarui informasi akun, email, dan kata sandi pemilik kos di SewaKos.</p>
                </div>

                <!-- Bagian 1: Informasi Profil -->
                <section class="pemilik-profile-card">
                    <div class="pemilik-partial-wrap">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </section>

                <!-- Bagian 2: Perbarui Kata Sandi -->
                <section class="pemilik-profile-card">
                    <div class="pemilik-partial-wrap">
                        @include('profile.partials.update-password-form')
                    </div>
                </section>

                <!-- Bagian 3: Hapus Akun -->
                <section class="pemilik-profile-card">
                    <div class="pemilik-partial-wrap">
                        @include('profile.partials.delete-user-form')
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>

</html>
@else
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
@endif

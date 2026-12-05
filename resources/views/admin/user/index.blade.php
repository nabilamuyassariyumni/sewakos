<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - SewaKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS halaman manajemen pengguna -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user.css') }}">
</head>

<body class="admin-body">
    @php
        $daftarUser = $users ?? collect();
        $roleAktif = $role ?? request('role', 'semua');
        $cariAktif = $cari ?? request('cari', request('q', ''));
    @endphp

    <div class="admin-layout">
        <!-- Memanggil sidebar terpisah milik Admin -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar: pencarian global, tanggal, notifikasi, dan profil -->
            <header class="admin-topbar">
                <form action="{{ route('admin.user.index') }}" method="GET" class="admin-search-box">
                    @if ($roleAktif !== 'semua')
                        <input type="hidden" name="role" value="{{ $roleAktif }}">
                    @endif
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" value="{{ $cariAktif }}"
                        placeholder="Cari nama atau email pengguna...">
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

            <main class="admin-content">
                <!-- Judul dan deskripsi halaman -->
                <div class="user-header">
                    <h1>Manajemen Pengguna</h1>
                    <p>Kelola seluruh data pengguna SewaKos.</p>
                </div>

                <!-- Tab filter berdasarkan role dan kotak pencarian -->
                <div class="user-toolbar">
                    <div class="user-role-tabs">
                        <a href="{{ request()->fullUrlWithQuery(['role' => 'semua', 'page' => null]) }}"
                            class="user-tab-btn {{ $roleAktif === 'semua' ? 'active' : '' }}">
                            <span>Semua</span>
                            <span class="user-tab-count">{{ $semuaCount ?? $daftarUser->count() }}</span>
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(['role' => 'pencari', 'page' => null]) }}"
                            class="user-tab-btn {{ $roleAktif === 'pencari' ? 'active' : '' }}">
                            <span>Pencari</span>
                            <span class="user-tab-count">{{ $pencariCount ?? 0 }}</span>
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(['role' => 'pemilik', 'page' => null]) }}"
                            class="user-tab-btn {{ $roleAktif === 'pemilik' ? 'active' : '' }}">
                            <span>Pemilik</span>
                            <span class="user-tab-count">{{ $pemilikCount ?? 0 }}</span>
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(['role' => 'admin', 'page' => null]) }}"
                            class="user-tab-btn {{ $roleAktif === 'admin' ? 'active' : '' }}">
                            <span>Admin</span>
                            <span class="user-tab-count">{{ $adminCount ?? 0 }}</span>
                        </a>
                    </div>

                    <form action="{{ route('admin.user.index') }}" method="GET" class="user-search-form">
                        @if ($roleAktif !== 'semua')
                            <input type="hidden" name="role" value="{{ $roleAktif }}">
                        @endif
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="cari" value="{{ $cariAktif }}"
                            placeholder="Cari nama atau email...">
                    </form>
                </div>

                <!-- Tabel daftar pengguna -->
                <section class="user-table-card">
                    <div class="table-responsive">
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Terdaftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarUser as $index => $user)
                                    @php
                                        $nomor = method_exists($daftarUser, 'firstItem')
                                            ? $daftarUser->firstItem() + $index
                                            : $index + 1;
                                        $roleLower = strtolower($user->role ?? '');
                                        $roleClass = match ($roleLower) {
                                            'pemilik' => 'is-pemilik',
                                            'pencari' => 'is-pencari',
                                            'admin' => 'is-admin',
                                            default => 'is-default',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="user-no">{{ $nomor }}</td>
                                        <td class="user-nama">{{ $user->name }}</td>
                                        <td class="user-email">{{ $user->email }}</td>
                                        <td>
                                            <span class="role-badge {{ $roleClass }}">
                                                {{ ucfirst($user->role ?? '-') }}
                                            </span>
                                        </td>
                                        <td>
                                            {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->locale('id')->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.user.show', $user->id) }}"
                                                class="btn-lihat-detail">
                                                Lihat Detail
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="user-empty">
                                            Belum ada data pengguna yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if (method_exists($daftarUser, 'links'))
                        <div class="user-pagination">
                            {{ $daftarUser->links() }}
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>

</html>

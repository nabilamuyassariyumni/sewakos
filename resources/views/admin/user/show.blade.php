<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengguna - SewaKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS halaman detail pengguna -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/user-show.css') }}">
</head>

<body class="admin-body">
    @php
        $namaUser = $user->name ?? 'Pengguna';
        $inisial = collect(explode(' ', trim($namaUser)))
            ->filter()
            ->take(2)
            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
            ->implode('');
        $roleLower = strtolower($user->role ?? '');
        $roleClass = match ($roleLower) {
            'pemilik' => 'is-pemilik',
            'pencari' => 'is-pencari',
            'admin' => 'is-admin',
            default => 'is-default',
        };
    @endphp

    <div class="admin-layout">
        <!-- Sidebar terpisah milik Admin -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar -->
            <header class="admin-topbar">
                <form action="{{ route('admin.user.index') }}" method="GET" class="admin-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" placeholder="Cari nama atau email pengguna...">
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
                <!-- Header halaman dan tombol kembali ke daftar pengguna -->
                <div class="user-detail-header">
                    <div>
                        <h1>Detail Pengguna</h1>
                        <p>Informasi akun dan aktivitas pengguna di platform SewaKos.</p>
                    </div>

                    <a href="{{ route('admin.user.index') }}" class="btn-kembali-user">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>

                <!-- Kartu informasi profil pengguna -->
                <section class="user-profile-card">
                    <div class="user-profile-top">
                        <div class="user-big-avatar">{{ $inisial ?: 'US' }}</div>
                        <div>
                            <div class="user-profile-name">{{ $namaUser }}</div>
                            <span class="role-badge {{ $roleClass }}">{{ ucfirst($user->role ?? '-') }}</span>
                        </div>
                    </div>

                    <div class="user-info-grid">
                        <div class="user-info-item">
                            <span class="user-info-label">Alamat Email</span>
                            <span class="user-info-val">{{ $user->email }}</span>
                        </div>

                        <div class="user-info-item">
                            <span class="user-info-label">ID Pengguna</span>
                            <span class="user-info-val">#{{ $user->id }}</span>
                        </div>

                        <div class="user-info-item">
                            <span class="user-info-label">Tanggal Terdaftar</span>
                            <span class="user-info-val">
                                {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                            </span>
                        </div>
                    </div>
                </section>

                <!-- Data tambahan sesuai role pengguna -->
                @if ($roleLower === 'pemilik')
                    <section class="user-activity-card">
                        <h2>Kos Milik {{ $namaUser }} ({{ $kosMilikUser->count() }})</h2>
                        @if ($kosMilikUser->isNotEmpty())
                            <div class="table-responsive">
                                <table class="activity-table">
                                    <thead>
                                        <tr>
                                            <th>Nama Kos</th>
                                            <th>Kategori</th>
                                            <th>Harga / Bulan</th>
                                            <th>Status Verifikasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kosMilikUser as $k)
                                            <tr>
                                                <td><strong>{{ $k->nama_kos }}</strong></td>
                                                <td>{{ $k->kategori }}</td>
                                                <td>Rp {{ number_format($k->harga ?? 0, 0, ',', '.') }}</td>
                                                <td>{{ ucfirst($k->status_verifikasi ?? 'menunggu') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.kos.show', $k->id) }}"
                                                        class="activity-link">Lihat Kos</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="activity-empty">Pengguna ini belum mendaftarkan data kos.</p>
                        @endif
                    </section>
                @elseif ($roleLower === 'pencari')
                    <section class="user-activity-card">
                        <h2>Riwayat Booking {{ $namaUser }} ({{ $bookingPencari->count() }})</h2>
                        @if ($bookingPencari->isNotEmpty())
                            <div class="table-responsive">
                                <table class="activity-table">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>Kos</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Total Harga</th>
                                            <th>Status Booking</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($bookingPencari as $b)
                                            <tr>
                                                <td>{{ $b->order_id ?: 'BOOKING-' . $b->id }}</td>
                                                <td>{{ $b->kos->nama_kos ?? '-' }}</td>
                                                <td>{{ $b->tanggal_mulai ? \Carbon\Carbon::parse($b->tanggal_mulai)->locale('id')->translatedFormat('d M Y') : '-' }}
                                                </td>
                                                <td>Rp {{ number_format($b->total_harga ?? 0, 0, ',', '.') }}</td>
                                                <td>{{ ucfirst($b->status ?? '-') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="activity-empty">Pengguna ini belum memiliki riwayat booking.</p>
                        @endif
                    </section>
                @endif
            </main>
        </div>
    </div>
</body>

</html>

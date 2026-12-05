<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kos - {{ $kos->nama_kos }} | SewaKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS khusus halaman detail kos -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/detail-kos.css') }}">
</head>

<body class="admin-body">
    @php
        $statusVerif = $kos->status_verifikasi ?? 'menunggu';
        $namaPemilik = $kos->pemilik->name ?? 'Pemilik Kos';
        $inisialPemilik = collect(explode(' ', trim($namaPemilik)))
            ->filter()
            ->take(2)
            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
            ->implode('');
    @endphp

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

            <main class="admin-content">
                <!-- Header halaman dan tombol navigasi -->
                <div class="detail-header-bar">
                    <div>
                        <h1>{{ $kos->nama_kos }}</h1>
                        <p>Detail lengkap informasi properti kos, fasilitas, aturan, dan data pemilik.</p>
                    </div>

                    <div class="detail-header-actions">
                        <a href="{{ route('admin.kos.semua') }}" class="btn-outline-back">
                            <i class="fa-solid fa-arrow-left"></i> Kembali ke Kelola Kos
                        </a>

                        <a href="{{ route('admin.kos.show', $kos->id) }}" class="btn-primary-verif">
                            <i class="fa-regular fa-circle-check"></i> Halaman Verifikasi
                        </a>
                    </div>
                </div>

                <!-- Konten 2 kolom -->
                <div class="detail-kos-grid">
                    <!-- Kolom kiri: Foto & Spesifikasi Kos -->
                    <div class="detail-col-stack">
                        <section class="info-card">
                            <div class="info-card-title">Foto Properti Kos</div>
                            @if (!empty($kos->foto))
                                <img src="{{ asset('storage/' . $kos->foto) }}" alt="Foto {{ $kos->nama_kos }}"
                                    class="kos-hero-img">
                            @else
                                <div class="kos-hero-empty">Foto kos belum tersedia.</div>
                            @endif
                        </section>

                        <section class="info-card">
                            <div class="info-card-title">Informasi &amp; Spesifikasi Kos</div>

                            <div class="spec-list">
                                <div class="spec-item">
                                    <span class="spec-label">Nama Kos</span>
                                    <span class="spec-val">{{ $kos->nama_kos }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Kategori</span>
                                    <span class="spec-val">{{ $kos->kategori ?? '-' }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Harga Sewa</span>
                                    <span class="spec-val is-price">
                                        Rp {{ number_format($kos->harga ?? 0, 0, ',', '.') }} / bulan
                                    </span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Alamat Lengkap</span>
                                    <span class="spec-val is-normal">{{ $kos->alamat }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Jumlah Kamar</span>
                                    <span class="spec-val">{{ $kos->jumlah_kamar ?? 0 }} Kamar</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Ketersediaan</span>
                                    <span
                                        class="spec-val">{{ !empty($kos->tersedia) ? 'Tersedia' : 'Tidak Tersedia' }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Status Verifikasi</span>
                                    <div>
                                        @if ($statusVerif === 'disetujui')
                                            <span class="status-pill is-approved">Disetujui</span>
                                        @elseif ($statusVerif === 'ditolak')
                                            <span class="status-pill is-rejected">Ditolak</span>
                                        @else
                                            <span class="status-pill is-pending">Menunggu Verifikasi</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Deskripsi</span>
                                    <span class="spec-val is-normal">{{ $kos->deskripsi ?: '-' }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Fasilitas</span>
                                    <span class="spec-val is-normal">{{ $kos->fasilitas ?: '-' }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-label">Aturan Kos</span>
                                    <span class="spec-val is-normal">{{ $kos->aturan ?: '-' }}</span>
                                </div>
                            </div>
                        </section>
                    </div>

                    <!-- Kolom kanan: Data Pemilik & Ringkasan Booking -->
                    <div class="detail-col-stack">
                        <section class="info-card">
                            <div class="info-card-title">Pemilik Kos</div>

                            <div class="owner-box">
                                <div class="owner-avatar">{{ $inisialPemilik ?: 'PM' }}</div>
                                <div>
                                    <div class="owner-name">{{ $namaPemilik }}</div>
                                    <div class="owner-email">{{ $kos->pemilik->email ?? '-' }}</div>
                                </div>
                            </div>

                            @if (!empty($kos->pemilik))
                                <a href="{{ route('admin.user.show', $kos->pemilik->id) }}" class="btn-outline-back">
                                    <i class="fa-regular fa-user"></i> Lihat Profil Pemilik
                                </a>
                            @endif
                        </section>

                        <section class="info-card">
                            <div class="info-card-title">Ringkasan Aktivitas Kos</div>
                            <div class="mini-stats-row">
                                <div class="mini-stat-box">
                                    <span>Total Booking</span>
                                    <strong>{{ $totalBookingKos ?? 0 }}</strong>
                                </div>
                                <div class="mini-stat-box">
                                    <span>Booking Disetujui</span>
                                    <strong>{{ $bookingAktifKos ?? 0 }}</strong>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

</html>

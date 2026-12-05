<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pemilik - SewaKos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pemilik/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard-pemilik.css') }}">
</head>

<body class="pemilik-body">
    <div class="pemilik-wrapper">
        @include('pemilik.components.sidebar')

        <div class="pemilik-main">
            <header class="pemilik-topbar">
                <form
                    action="{{ \Illuminate\Support\Facades\Route::has('pemilik.booking.index') ? route('pemilik.booking.index') : (\Illuminate\Support\Facades\Route::has('booking.index') ? route('booking.index') : '#') }}"
                    method="GET" class="topbar-search">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari kamar, nama penyewa, nomor invoice...">
                </form>

                <div class="topbar-right">
                    <span class="topbar-date">
                        <i class="fa-regular fa-calendar"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y • H:i') }} WIB
                    </span>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('profile.edit') ? route('profile.edit') : '#' }}"
                        class="topbar-profile-btn" title="Profil Akun">
                        <i class="fa-regular fa-user"></i>
                    </a>
                </div>
            </header>

            <main class="pemilik-content">
                <div class="page-greeting">
                    <h1>Selamat Datang Kembali, {{ auth()->user()->name ?? 'Pemilik Kos' }}!</h1>
                    <p>Pantau okupansi kamar, permohonan booking masuk, dan kelola operasional kos Anda secara praktis
                        hari ini.</p>
                </div>

                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                <section class="kpi-grid">
                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">TOTAL KOS</span>
                            <span class="kpi-icon-box">
                                <i class="fa-regular fa-building"></i>
                            </span>
                        </div>
                        <div class="kpi-value">
                            {{ $totalKos ?? 0 }} <span class="kpi-unit">Unit Properti</span>
                        </div>
                        <div class="kpi-sub text-green">
                            <i class="fa-solid fa-circle-check"></i>
                            {{ $kosAktif ?? 0 }} Aktif Terverifikasi
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">JUMLAH KAMAR</span>
                            <span class="kpi-icon-box">
                                <i class="fa-solid fa-bed"></i>
                            </span>
                        </div>
                        <div class="kpi-value">
                            {{ $totalKamar ?? 0 }} <span class="kpi-unit">Total Kamar</span>
                        </div>
                        <div class="kpi-sub text-green">
                            <i class="fa-solid fa-door-open"></i>
                            {{ $kamarTersedia ?? 0 }} Kos Tersedia
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">BOOKING MASUK</span>
                            <span class="kpi-icon-box">
                                <i class="fa-regular fa-clipboard"></i>
                            </span>
                        </div>
                        <div class="kpi-value">
                            {{ $totalBooking ?? 0 }} <span class="kpi-unit">Permintaan Sewa</span>
                        </div>
                        <div class="kpi-sub text-amber">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            {{ $menungguCount ?? 0 }} Perlu Konfirmasi Hari Ini
                        </div>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-top">
                            <span class="kpi-label">TOTAL PENDAPATAN</span>
                            <span class="kpi-icon-box">
                                <i class="fa-regular fa-credit-card"></i>
                            </span>
                        </div>
                        <div class="kpi-value">
                            Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="kpi-sub text-blue">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                            Akumulasi Sewa Masuk
                        </div>
                    </div>
                </section>

                <section class="panel-card">
                    <div class="panel-header">
                        <div class="panel-title-group">
                            <h2>Booking Masuk Menunggu Persetujuan</h2>
                            <span class="pill-badge">{{ ($bookingMenunggu ?? collect())->count() }} Permintaan
                                Baru</span>
                        </div>
                    </div>

                    <div class="info-banner">
                        <i class="fa-solid fa-shield-halved info-banner-icon"></i>
                        <div class="info-banner-text">
                            <strong>Keamanan Pembayaran Terjamin oleh SewaKos Mitra:</strong>
                            <span>Seluruh calon penghuni di bawah ini mengajukan sewa melalui platform SewaKos.
                                Verifikasi tanggal masuk, durasi sewa, dan catatan penghuni sebelum menetapkan status
                                persetujuan.</span>
                        </div>
                    </div>

                    <div class="booking-list">
                        @forelse(($bookingMenunggu ?? collect()) as $booking)
                            @php
                                $namaPenyewa = $booking->pencari->name ?? 'Penyewa';
                                $inisial = collect(explode(' ', trim($namaPenyewa)))
                                    ->filter()
                                    ->take(2)
                                    ->map(fn($kata) => strtoupper(substr($kata, 0, 1)))
                                    ->implode('');
                            @endphp

                            <div class="booking-item">
                                <div class="booking-left">
                                    <div class="booking-avatar">{{ $inisial ?: 'PN' }}</div>

                                    <div class="booking-details">
                                        <div class="booking-penyewa">
                                            {{ $namaPenyewa }}
                                            <span class="booking-kos-tag">•
                                                {{ $booking->kos->nama_kos ?? 'Kos' }}</span>
                                        </div>

                                        <div class="booking-meta">
                                            <span class="meta-inline">
                                                <i class="fa-regular fa-calendar"></i>
                                                Sewa: <strong>{{ $booking->durasi_bulan }} Bulan</strong>
                                                (Rp {{ number_format($booking->total_harga, 0, ',', '.') }})
                                            </span>
                                            <span class="meta-inline">
                                                <i class="fa-solid fa-arrow-turn-up"></i>
                                                Masuk:
                                                <strong>{{ \Carbon\Carbon::parse($booking->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }}</strong>
                                            </span>
                                        </div>

                                        @if (!empty($booking->catatan))
                                            <div class="booking-note">"{{ $booking->catatan }}"</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="booking-actions">
                                    @if ($booking->status === 'menunggu')
                                        @if (\Illuminate\Support\Facades\Route::has('pemilik.booking.tolak'))
                                            <form action="{{ route('pemilik.booking.tolak', $booking->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-tolak">
                                                    <i class="fa-solid fa-xmark"></i> Tolak
                                                </button>
                                            </form>
                                        @endif

                                        @if (\Illuminate\Support\Facades\Route::has('pemilik.booking.setujui'))
                                            <form action="{{ route('pemilik.booking.setujui', $booking->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-setujui">
                                                    <i class="fa-solid fa-check"></i> Setujui Booking
                                                </button>
                                            </form>
                                        @endif
                                    @elseif($booking->status === 'disetujui')
                                        <span class="status-pill-approved">
                                            <i class="fa-solid fa-check"></i> Disetujui
                                        </span>
                                    @else
                                        <span class="status-pill-neutral">{{ ucfirst($booking->status) }}</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">Belum ada booking masuk yang menunggu persetujuan.</div>
                        @endforelse
                    </div>
                </section>

                <div class="bottom-grid">
                    <section class="panel-card">
                        <div class="panel-header-col">
                            <h3>Jatuh Tempo Sewa</h3>
                            <p class="panel-subtitle">Daftar penghuni aktif yang masa sewanya segera berakhir.</p>
                        </div>

                        <div class="mini-list">
                            @forelse(($jatuhTempoMingguIni ?? collect()) as $item)
                                @php
                                    $tglSelesai = \Carbon\Carbon::parse($item->tanggal_mulai)->addMonths(
                                        (int) $item->durasi_bulan,
                                    );
                                    $sisaHari = max(0, \Carbon\Carbon::today()->diffInDays($tglSelesai, false));
                                @endphp
                                <div class="mini-row">
                                    <div>
                                        <div class="mini-title">{{ $item->pencari->name ?? 'Penghuni' }}</div>
                                        <div class="mini-sub">
                                            <i class="fa-regular fa-calendar"></i>
                                            {{ $tglSelesai->locale('id')->translatedFormat('d M Y') }}
                                            <span class="sisa-hari">Sisa {{ $sisaHari }} Hari</span>
                                        </div>
                                    </div>
                                    <div class="mini-price text-right">
                                        <strong>Rp {{ number_format($item->kos->harga ?? 0, 0, ',', '.') }}</strong>
                                        <span>/ bulan</span>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">Tidak ada jadwal jatuh tempo sewa terdekat.</div>
                            @endforelse
                        </div>

                        <div class="panel-footer-link">
                            <a
                                href="{{ \Illuminate\Support\Facades\Route::has('pemilik.booking.index') ? route('pemilik.booking.index') : (\Illuminate\Support\Facades\Route::has('booking.index') ? route('booking.index') : '#') }}">
                                Lihat Semua Penghuni <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </section>

                    <section class="panel-card">
                        <div class="panel-header">
                            <h3>Aktivitas Keuangan Terbaru</h3>
                            <a href="{{ \Illuminate\Support\Facades\Route::has('pemilik.booking.index') ? route('pemilik.booking.index', ['tab' => 'riwayat']) : '#' }}"
                                class="link-sm">
                                Lihat Riwayat Lengkap <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>

                        <div class="mini-list">
                            @forelse(($aktivitasTerbaru ?? collect()) as $trx)
                                <div class="mini-row">
                                    <div class="trx-left">
                                        <span class="trx-arrow">
                                            <i class="fa-solid fa-arrow-down-left"></i>
                                        </span>
                                        <div>
                                            <div class="mini-title">
                                                Sewa {{ $trx->durasi_bulan }} Bln - {{ $trx->kos->nama_kos ?? 'Kos' }}
                                            </div>
                                            <div class="mini-sub">
                                                Penghuni: {{ $trx->pencari->name ?? '-' }} • Ref:
                                                BK-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mini-price text-right">
                                        <strong class="text-green">+Rp
                                            {{ number_format($trx->total_harga, 0, ',', '.') }}</strong>
                                        <span>{{ optional($trx->created_at)->locale('id')->translatedFormat('d M, H:i') }}
                                            WIB</span>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">Belum ada aktivitas transaksi terbaru.</div>
                            @endforelse
                        </div>
                    </section>
                </div>
            </main>
        </div>
    </div>
</body>

</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking - SewaKos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pemilik/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pemilik/booking.css') }}">
</head>

<body class="pemilik-body">
    @php
        $daftarBooking = $bookings ?? ($bookingList ?? collect());
        $statusFilter = request('status', 'semua');
        $cariBooking = request('q', '');
    @endphp

    <div class="pemilik-wrapper">
        @include('pemilik.components.sidebar')

        <div class="pemilik-main">
            <header class="pemilik-topbar">
                <form action="{{ url()->current() }}" method="GET" class="topbar-search">
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="q" value="{{ $cariBooking }}"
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
                <div class="page-header-row">
                    <div>
                        <h1>Manajemen Booking</h1>
                        <p>Kelola pengajuan sewa yang masuk untuk kos milik Anda.</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                <div class="filter-toolbar">
                    <div class="filter-pills">
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'semua', 'page' => null]) }}"
                            class="filter-pill {{ $statusFilter === 'semua' ? 'active' : '' }}">
                            Semua
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu', 'page' => null]) }}"
                            class="filter-pill {{ $statusFilter === 'menunggu' ? 'active' : '' }}">
                            Menunggu
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui', 'page' => null]) }}"
                            class="filter-pill {{ $statusFilter === 'disetujui' ? 'active' : '' }}">
                            Disetujui
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak', 'page' => null]) }}"
                            class="filter-pill {{ $statusFilter === 'ditolak' ? 'active' : '' }}">
                            Ditolak
                        </a>
                    </div>

                    <form action="{{ url()->current() }}" method="GET" class="booking-search-box">
                        @if (request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <i class="fa-solid fa-magnifying-glass booking-search-icon"></i>
                        <input type="text" name="q" value="{{ $cariBooking }}"
                            placeholder="Cari nama pencari atau kos...">
                    </form>
                </div>

                <div class="booking-cards-wrap">
                    @forelse($daftarBooking as $booking)
                        @php
                            $statusBooking = $booking->status ?? 'menunggu';
                            $statusBayar = strtolower($booking->status_pembayaran ?? '');
                        @endphp

                        <article class="mgmt-booking-card">
                            <div class="mgmt-card-top">
                                <div>
                                    <div class="mgmt-booking-id">Booking #{{ $booking->id }}</div>
                                    <h2 class="mgmt-kos-name">{{ $booking->kos->nama_kos ?? 'Kos' }}</h2>
                                </div>

                                <div class="mgmt-top-right">
                                    @if ($statusBooking === 'disetujui')
                                        <span class="badge-status is-approved">
                                            <i class="fa-solid fa-circle-check"></i> Disetujui
                                        </span>
                                    @elseif($statusBooking === 'menunggu')
                                        <span class="badge-status is-pending">
                                            <i class="fa-regular fa-clock"></i> Menunggu
                                        </span>
                                    @elseif($statusBooking === 'ditolak')
                                        <span class="badge-status is-rejected">
                                            <i class="fa-solid fa-circle-xmark"></i> Ditolak
                                        </span>
                                    @else
                                        <span class="badge-status is-neutral">
                                            {{ ucfirst($statusBooking) }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="mgmt-details-grid">
                                <div class="mgmt-detail-cell">
                                    <span class="mgmt-detail-label">Nama Pencari</span>
                                    <span class="mgmt-detail-value">{{ $booking->pencari->name ?? '-' }}</span>
                                </div>

                                <div class="mgmt-detail-cell">
                                    <span class="mgmt-detail-label">Tanggal Mulai</span>
                                    <span class="mgmt-detail-value">
                                        {{ \Carbon\Carbon::parse($booking->tanggal_mulai)->locale('id')->translatedFormat('d M Y') }}
                                    </span>
                                </div>

                                <div class="mgmt-detail-cell">
                                    <span class="mgmt-detail-label">Durasi Sewa</span>
                                    <span class="mgmt-detail-value">{{ $booking->durasi_bulan }} Bulan</span>
                                </div>

                                <div class="mgmt-detail-cell">
                                    <span class="mgmt-detail-label">Total Harga</span>
                                    <span class="mgmt-detail-value">
                                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            @if ($statusBayar !== '')
                                <div class="mgmt-payment-row">
                                    <div class="mgmt-payment-box">
                                        <span class="mgmt-detail-label">Status Pembayaran</span>
                                        @if (in_array($statusBayar, ['berhasil', 'lunas', 'settlement', 'capture'], true))
                                            <span class="payment-pill is-paid">LUNAS</span>
                                        @elseif(in_array($statusBayar, ['menunggu_pembayaran', 'menunggu', 'pending'], true))
                                            <span class="payment-pill is-unpaid">MENUNGGU</span>
                                        @elseif(in_array($statusBayar, ['gagal', 'kedaluwarsa', 'expire', 'deny', 'cancel'], true))
                                            <span
                                                class="payment-pill is-failed">{{ strtoupper(str_replace('_', ' ', $statusBayar)) }}</span>
                                        @else
                                            <span
                                                class="payment-pill is-muted">{{ strtoupper(str_replace('_', ' ', $statusBayar)) }}</span>
                                        @endif
                                    </div>

                                    @if ($statusBooking === 'menunggu')
                                        <div class="mgmt-actions">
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

                                            @if (\Illuminate\Support\Facades\Route::has('pemilik.booking.terima'))
                                                <form action="{{ route('pemilik.booking.terima', $booking->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn-setujui">
                                                        <i class="fa-solid fa-check"></i> Setujui Booking
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @elseif($statusBooking === 'menunggu')
                                <div class="mgmt-payment-row">
                                    <span></span>
                                    <div class="mgmt-actions">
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
                                                <button type="submit" class="btn-setujui">
                                                    <i class="fa-solid fa-check"></i> Setujui Booking
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            @if (!empty($booking->catatan))
                                <div class="mgmt-catatan">
                                    Catatan Pencari: "{{ $booking->catatan }}"
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="empty-state-card">
                            Belum ada data booking yang sesuai dengan filter atau pencarian.
                        </div>
                    @endforelse
                </div>

                @if (method_exists($daftarBooking, 'links'))
                    <div class="pagination-wrap">
                        {{ $daftarBooking->links() }}
                    </div>
                @endif
            </main>
        </div>
    </div>
</body>

</html>

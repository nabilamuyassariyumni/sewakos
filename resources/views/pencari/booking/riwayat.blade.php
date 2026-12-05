<x-app-layout>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pencari/riwayat-booking.css') }}">

    @include('pencari.components.navbar')

    <main class="riwayat-container">

        {{-- Breadcrumb --}}
        <div class="riwayat-breadcrumb">
            <a href="{{ route('dashboard.pencari') }}"><i class="fa-solid fa-house"></i> Beranda</a>
            <span>/</span>
            <strong>Riwayat Booking</strong>
        </div>

        {{-- Header --}}
        <div class="riwayat-header">
            <h1>Riwayat Booking</h1>
            <p>Pantau status verifikasi, invoice sewa, dan pengajuan Kos</p>
        </div>

        {{-- Daftar Booking --}}
        @forelse ($bookings as $booking)
            <div class="booking-card">
                {{-- Header Card --}}
                <div class="booking-card-header">
                    <div>
                        <span
                            class="booking-id">#BK-{{ $booking->created_at->format('Y') }}-{{ str_pad($booking->id, 4, '0', STR_PAD_LEFT) }}</span>
                        <span class="booking-date"><i class="fa-regular fa-calendar"></i> Diajukan:
                            {{ $booking->created_at->format('d M Y') }}</span>
                    </div>
                    <span
                        class="status-badge
                        @if ($booking->status === 'disetujui') disetujui
                        @elseif($booking->status === 'menunggu') menunggu
                        @elseif($booking->status === 'ditolak') ditolak
                        @else selesai @endif">
                        @if ($booking->status === 'disetujui')
                            <i class="fa-solid fa-circle-check"></i> Disetujui Pemilik
                        @elseif($booking->status === 'menunggu')
                            <i class="fa-solid fa-clock"></i> Menunggu Konfirmasi Pemilik
                        @elseif($booking->status === 'ditolak')
                            <i class="fa-solid fa-circle-xmark"></i> Pengajuan Ditolak
                        @else
                            <i class="fa-solid fa-key"></i> Selesai & Aktif Menghuni
                        @endif
                    </span>
                </div>

                {{-- Body Card --}}
                <div class="booking-card-body">
                    @if ($booking->kos->foto)
                        <img src="{{ asset('storage/' . $booking->kos->foto) }}" alt="{{ $booking->kos->nama_kos }}"
                            class="booking-image">
                    @else
                        <div class="booking-image-placeholder">Foto belum tersedia</div>
                    @endif

                    <div class="booking-info">
                        <div class="booking-title">{{ $booking->kos->nama_kos }}</div>
                        <div class="booking-address"><i class="fa-solid fa-location-dot"></i>
                            {{ $booking->kos->alamat }}</div>

                        {{-- Grid Detail --}}
                        <div class="booking-grid">
                            <div class="booking-grid-item">
                                <span class="booking-grid-label">Tanggal Masuk</span>
                                <span class="booking-grid-value">{{ $booking->tanggal_mulai->format('d M Y') }}</span>
                                <span class="booking-grid-sub">Check-in: 09:00 WIB</span>
                            </div>
                            <div class="booking-grid-item">
                                <span class="booking-grid-label">Durasi Sewa</span>
                                <span class="booking-grid-value">{{ $booking->durasi_bulan }} Bulan</span>
                                <span class="booking-grid-sub">Reguler Semester</span>
                            </div>
                            <div class="booking-grid-item">
                                <span class="booking-grid-label">Status Bayar</span>
                                <span class="booking-grid-value">
                                    <span
                                        class="status-pembayaran {{ str_replace('_', '-', $booking->status_pembayaran) }}">
                                        {{ match ($booking->status_pembayaran) {
                                            'belum_ada' => 'Belum Bayar',
                                            'menunggu_pembayaran' => 'Menunggu Pembayaran',
                                            'berhasil' => 'Lunas',
                                            'gagal' => 'Batal',
                                            'kedaluwarsa' => 'Kedaluwarsa',
                                            default => $booking->status_pembayaran,
                                        } }}
                                    </span>
                                </span>
                                <span class="booking-grid-sub">VA Mandiri / QRIS</span>
                            </div>
                            <div class="booking-grid-item">
                                <span class="booking-grid-label">Total Tagihan</span>
                                <span class="booking-grid-value price">Rp
                                    {{ number_format($booking->total_harga, 0, ',', '.') }}</span>
                                <span class="booking-grid-sub">Termasuk listrik & WiFi</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Card --}}
                <div class="booking-card-footer">
                    @if ($booking->status === 'menunggu')
                        <a href="#" class="btn-action btn-secondary"><i class="fa-solid fa-xmark"></i> Batalkan
                            Pengajuan</a>
                        <a href="{{ route('pencari.booking.show', $booking->id) }}"
                            class="btn-action btn-primary">Lihat Rincian <i class="fa-solid fa-arrow-right"></i></a>
                    @elseif($booking->status === 'disetujui')
                        <a href="#" class="btn-action btn-secondary"><i class="fa-solid fa-comment-dots"></i>
                            Hubungi Ibu Kos</a>
                        <a href="{{ route('pencari.booking.show', $booking->id) }}"
                            class="btn-action btn-outline">Lihat Detail</a>
                        @if ($booking->status_pembayaran !== 'berhasil')
                            <a href="{{ route('pencari.booking.pembayaran', $booking->id) }}"
                                class="btn-action btn-primary"><i class="fa-solid fa-credit-card"></i> Bayar
                                Sekarang</a>
                        @endif
                    @elseif($booking->status === 'ditolak')
                        <a href="{{ route('pencari.kos.index') }}" class="btn-action btn-primary">Cari Kos Sekitar
                            UNAND Lainnya <i class="fa-solid fa-arrow-right"></i></a>
                    @elseif($booking->status_pembayaran === 'berhasil')
                        <a href="#" class="btn-action btn-secondary"><i class="fa-solid fa-download"></i> Unduh
                            Kwitansi</a>
                        <a href="#" class="btn-action btn-outline">Kelola Kamar</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <i class="fa-regular fa-receipt"></i>
                <h3>Belum Ada Riwayat Booking</h3>
                <p>Kamu belum pernah mengajukan sewa kos.</p>
                <a href="{{ route('pencari.kos.index') }}" class="btn-action btn-primary">Cari Kos Sekarang</a>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if ($bookings->hasPages())
            <div class="pagination-wrapper">
                <span class="pagination-info">Menampilkan {{ $bookings->firstItem() }} sampai
                    {{ $bookings->lastItem() }} dari {{ $bookings->total() }} booking aktif</span>
                <div>{{ $bookings->links() }}</div>
            </div>
        @endif

    </main>

</x-app-layout>

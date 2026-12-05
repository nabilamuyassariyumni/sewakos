<x-app-layout>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pencari/konfirmasi-booking.css') }}">

    @include('pencari.components.navbar')

    <main class="konfirmasi-container">

        {{-- Breadcrumb --}}
        <div class="konfirmasi-breadcrumb">
            <a href="{{ route('dashboard.pencari') }}"><i class="fa-solid fa-house"></i> Beranda</a>
            <span>/</span>
            <a href="{{ route('pencari.kos.detail', $booking->kos_id) }}">Detail Kos {{ $booking->kos->nama_kos }}</a>
            <span>/</span>
            <strong>Konfirmasi Booking</strong>
        </div>

        {{-- Header --}}
        <div class="konfirmasi-header">
            <h1>Status Pengajuan Sewa Kos</h1>
            <a href="{{ route('dashboard.pencari') }}" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Kembali
                ke Beranda</a>
        </div>

        {{-- Stepper --}}
        <div class="stepper">
            <div class="step completed">
                <div class="step-circle"><i class="fa-solid fa-check"></i></div>
                <div class="step-info">
                    <strong>Pengajuan Sewa</strong>
                    <span>Formulir & durasi terisi</span>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step {{ $booking->status === 'menunggu' ? 'active' : 'completed' }}">
                <div class="step-circle">{{ $booking->status === 'menunggu' ? '2' : '✓' }}</div>
                <div class="step-info">
                    <strong>Persetujuan Pemilik</strong>
                    <span>{{ $booking->status === 'menunggu' ? 'Menunggu verifikasi' : 'Disetujui Pemilik' }}</span>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step {{ $booking->status === 'disetujui' ? 'active' : '' }}">
                <div class="step-circle">3</div>
                <div class="step-info">
                    <strong>Pembayaran & Check-In</strong>
                    <span>{{ $booking->status === 'disetujui' ? 'Siap dibayar' : 'Pembayaran aman' }}</span>
                </div>
            </div>
        </div>

        {{-- Pesan Sukses --}}
        @if ($booking->status === 'menunggu')
            <div class="konfirmasi-success">
                <div class="konfirmasi-success-icon"><i class="fa-solid fa-check"></i></div>
                <div>
                    <h1>Pengajuan Berhasil Dikirim!</h1>
                    <p>Pengajuan sewa kos kamu sudah tersimpan. Silakan tunggu konfirmasi dari pemilik kos.</p>
                </div>
            </div>
        @elseif ($booking->status === 'disetujui')
            <div class="konfirmasi-success">
                <div class="konfirmasi-success-icon"><i class="fa-solid fa-check"></i></div>
                <div>
                    <h1>Pengajuan Sewa Disetujui Pemilik!</h1>
                    <p>Kabar baik! Pemilik kos telah menyetujui permohonan sewa Anda. Silakan lanjutkan ke proses
                        pembayaran.</p>
                </div>
            </div>
        @endif

        {{-- Status Badge --}}
        <div class="konfirmasi-status">
            <span class="status-label">Status Pengajuan</span>
            <span class="status-badge {{ $booking->status }}">
                {{ $booking->status === 'menunggu' ? 'Menunggu Persetujuan Pemilik' : ($booking->status === 'disetujui' ? 'Disetujui - Siap Bayar' : 'Ditolak') }}
            </span>
        </div>

        {{-- Card Ringkasan --}}
        <section class="konfirmasi-card">
            <h2>Ringkasan Pengajuan Sewa</h2>

            {{-- Info Kos --}}
            <div class="konfirmasi-kos">
                @if ($booking->kos->foto)
                    <img src="{{ asset('storage/' . $booking->kos->foto) }}" alt="{{ $booking->kos->nama_kos }}"
                        class="konfirmasi-kos-image">
                @else
                    <div class="konfirmasi-kos-placeholder">Foto belum tersedia</div>
                @endif
                <div class="konfirmasi-kos-info">
                    <span class="konfirmasi-category">{{ $booking->kos->kategori }}</span>
                    <h3>{{ $booking->kos->nama_kos }}</h3>
                    <p><i class="fa-solid fa-location-dot"></i> {{ $booking->kos->alamat }}</p>
                    <strong>Rp {{ number_format($booking->kos->harga, 0, ',', '.') }} / bulan</strong>
                </div>
            </div>

            <div class="konfirmasi-divider"></div>

            {{-- Detail Booking --}}
            <div class="konfirmasi-details">
                <div class="konfirmasi-detail-row">
                    <span>Nomor Booking</span>
                    <strong>#{{ $booking->id }}</strong>
                </div>
                <div class="konfirmasi-detail-row">
                    <span>Nama Pencari</span>
                    <strong>{{ $booking->pencari->name }}</strong>
                </div>
                <div class="konfirmasi-detail-row">
                    <span>Nama Pemilik</span>
                    <strong>{{ $booking->pemilik->name }}</strong>
                </div>
                <div class="konfirmasi-detail-row">
                    <span>Tanggal Mulai Sewa</span>
                    <strong>{{ $booking->tanggal_mulai->format('d M Y') }}</strong>
                </div>
                <div class="konfirmasi-detail-row">
                    <span>Durasi Sewa</span>
                    <strong>{{ $booking->durasi_bulan }} Bulan</strong>
                </div>
                <div class="konfirmasi-detail-row">
                    <span>Catatan</span>
                    <strong>{{ $booking->catatan ?: 'Tidak ada catatan' }}</strong>
                </div>
            </div>

            <div class="konfirmasi-divider"></div>

            {{-- Total --}}
            <div class="konfirmasi-total">
                <span>Total Biaya Sewa</span>
                <strong>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</strong>
            </div>

            <p class="konfirmasi-note">
                @if ($booking->status === 'menunggu')
                    Pembayaran belum dilakukan. Silakan menunggu persetujuan pemilik kos sebelum melanjutkan ke tahap
                    pembayaran.
                @elseif ($booking->status === 'disetujui')
                    Kamar siap dikunci. Selesaikan pembayaran sebelum batas waktu berakhir untuk konfirmasi instan.
                @endif
            </p>
        </section>

        {{-- Tombol Aksi --}}
        <div class="konfirmasi-actions">
            @if ($booking->status === 'disetujui')
                <a href="{{ route('pencari.booking.pembayaran', $booking->id) }}" class="btn-primary">
                    <i class="fa-solid fa-credit-card"></i> Lanjut ke Pembayaran
                </a>
            @endif
            <a href="{{ route('pencari.booking.index') }}" class="btn-secondary">
                <i class="fa-solid fa-receipt"></i> Lihat Riwayat Booking
            </a>
            <a href="{{ route('pencari.kos.index') }}" class="btn-secondary">
                Kembali ke Beranda
            </a>
        </div>

    </main>

</x-app-layout>

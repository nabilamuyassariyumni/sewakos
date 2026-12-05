<x-app-layout>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pencari/pembayaran.css') }}">

    @include('pencari.components.navbar')

    <main class="payment-container">

        {{-- Breadcrumb --}}
        <div class="payment-breadcrumb">
            <a href="{{ route('dashboard.pencari') }}"><i class="fa-solid fa-house"></i> Beranda</a>
            <span>/</span>
            <a href="{{ route('pencari.kos.detail', $booking->kos_id) }}">Detail Kos {{ $booking->kos->nama_kos }}</a>
            <span>/</span>
            <a href="{{ route('pencari.booking.show', $booking->id) }}">Konfirmasi Booking</a>
            <span>/</span>
            <strong>Pembayaran</strong>
        </div>

        {{-- Header --}}
        <div class="payment-header">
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
            <div class="step completed">
                <div class="step-circle"><i class="fa-solid fa-check"></i></div>
                <div class="step-info">
                    <strong>Persetujuan Pemilik</strong>
                    <span>Disetujui Pemilik</span>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step {{ $booking->status_pembayaran === 'berhasil' ? 'completed' : 'active' }}">
                <div class="step-circle">{{ $booking->status_pembayaran === 'berhasil' ? '✓' : '3' }}</div>
                <div class="step-info">
                    <strong>Pembayaran & Check-In</strong>
                    <span>{{ $booking->status_pembayaran === 'berhasil' ? 'Pembayaran Berhasil' : 'Selesaikan pembayaran' }}</span>
                </div>
            </div>
        </div>

        {{-- Pesan Sukses (Jika Pembayaran Berhasil) --}}
        @if ($booking->status_pembayaran === 'berhasil')
            <div class="payment-success">
                <div class="payment-success-icon"><i class="fa-solid fa-check"></i></div>
                <div>
                    <h1>Pembayaran Telah Diterima! Kamar Berhasil Dipesan</h1>
                    <p>Terima kasih! Pembayaran sewa kos Anda telah berhasil diverifikasi. Kamar Anda kini telah resmi
                        terpesan dan siap untuk proses check-in.</p>
                </div>
            </div>
        @endif

        {{-- Status Badge --}}
        <div class="payment-status">
            <span class="status-label">Status Pengajuan</span>
            <span class="status-badge {{ $booking->status_pembayaran }}">
                @if ($booking->status_pembayaran === 'belum_ada')
                    Belum Bayar
                @elseif($booking->status_pembayaran === 'menunggu_pembayaran')
                    Menunggu Pembayaran
                @elseif($booking->status_pembayaran === 'berhasil')
                    Pembayaran Berhasil
                @elseif($booking->status_pembayaran === 'gagal')
                    Gagal
                @elseif($booking->status_pembayaran === 'kedaluwarsa')
                    Kedaluwarsa
                @endif
            </span>
        </div>

        {{-- Card Rincian Booking --}}
        <section class="payment-card">
            <h2>Rincian Booking</h2>

            <div class="payment-detail">
                <span>Nama Kos</span>
                <strong>{{ $booking->kos->nama_kos }}</strong>
            </div>
            <div class="payment-detail">
                <span>Nama Pemilik</span>
                <strong>{{ $booking->pemilik->name }}</strong>
            </div>
            <div class="payment-detail">
                <span>Tanggal Mulai</span>
                <strong>{{ $booking->tanggal_mulai->format('d M Y') }}</strong>
            </div>
            <div class="payment-detail">
                <span>Durasi Sewa</span>
                <strong>{{ $booking->durasi_bulan }} Bulan</strong>
            </div>
            <div class="payment-detail">
                <span>Status Booking</span>
                <strong>{{ ucfirst($booking->status) }}</strong>
            </div>
            <div class="payment-detail">
                <span>Status Pembayaran</span>
                <strong>
                    @if ($booking->status_pembayaran === 'berhasil')
                        <span style="color: #059669;">Lunas</span>
                    @elseif($booking->status_pembayaran === 'menunggu_pembayaran')
                        <span style="color: #B7791F;">Menunggu</span>
                    @else
                        <span style="color: #718096;">Belum Bayar</span>
                    @endif
                </strong>
            </div>

            <div class="payment-total">
                <span>Total Pembayaran</span>
                <h2>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</h2>
            </div>

            {{-- Tombol Aksi --}}
            <div class="payment-actions">
                @if ($booking->status_pembayaran === 'berhasil')
                    <button class="btn-pay btn-success" onclick="window.print()">
                        <i class="fa-solid fa-download"></i> Unduh Bukti Pembayaran / E-Receipt
                    </button>
                    <a href="{{ route('pencari.booking.index') }}" class="btn-secondary">
                        <i class="fa-solid fa-receipt"></i> Lihat Riwayat Booking
                    </a>
                @elseif ($booking->status_pembayaran === 'belum_ada' || $booking->status_pembayaran === 'menunggu_pembayaran')
                    <button type="button" id="pay-button" class="btn-pay">
                        <i class="fa-solid fa-credit-card"></i> Bayar Sekarang dengan Midtrans
                    </button>
                    <a href="{{ route('pencari.booking.show', $booking->id) }}" class="btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Konfirmasi
                    </a>
                @elseif ($booking->status_pembayaran === 'gagal')
                    <button type="button" class="btn-pay" style="background-color: #DC2626;"
                        onclick="window.location.href='{{ route('pencari.booking.pembayaran', $booking->id) }}?retry=true'">
                        <i class="fa-solid fa-rotate-right"></i> Coba Bayar Lagi
                    </button>
                    <a href="{{ route('pencari.booking.show', $booking->id) }}" class="btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali ke Konfirmasi
                    </a>
                @endif
            </div>
        </section>

    </main>

    {{-- Midtrans Snap Script --}}
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            var payButton = document.getElementById('pay-button');

            if (payButton) {
                payButton.onclick = function() {
                    var token = '{{ $booking->snap_token }}';

                    if (!token || token === '') {
                        alert('Token pembayaran tidak ditemukan. Silakan refresh halaman.');
                        return;
                    }

                    snap.pay(token, {
                        onSuccess: function(result) {
                            alert("Pembayaran berhasil!");
                            window.location.href = "{{ route('pencari.booking.index') }}";
                        },
                        onPending: function(result) {
                            alert("Menunggu pembayaran Anda!");
                            window.location.reload();
                        },
                        onError: function(result) {
                            alert("Pembayaran gagal, silakan coba lagi.");
                            window.location.reload();
                        },
                        onClose: function() {
                            alert('Anda menutup pop-up tanpa menyelesaikan pembayaran.');
                        }
                    });
                };
            }
        });
    </script>

</x-app-layout>

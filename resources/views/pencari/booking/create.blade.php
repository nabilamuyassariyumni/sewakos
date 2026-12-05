<x-app-layout>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pencari/booking.css') }}">

    <div class="booking-container">
        {{-- Breadcrumb --}}
        <div class="booking-breadcrumb">
            <a href="{{ route('dashboard.pencari') }}"><i class="fa-solid fa-house"></i> Beranda</a>
            <span>/</span>
            <a href="{{ route('pencari.kos.detail', $kos->id) }}">Detail Kos {{ $kos->nama_kos }}</a>
            <span>/</span>
            <strong>Ajukan Booking</strong>
        </div>

        {{-- Header --}}
        <div class="booking-header">
            <div>
                <h1>Formulir Pengajuan Sewa Kos</h1>
            </div>
            <a href="{{ route('pencari.kos.detail', $kos->id) }}" class="btn-back"><i
                    class="fa-solid fa-arrow-left"></i> Kembali ke Detail Kos</a>
        </div>

        {{-- Stepper --}}
        <div class="stepper">
            <div class="step active">
                <div class="step-circle">1</div>
                <div class="step-info">
                    <strong>Pengajuan Sewa</strong>
                    <span>Lengkapi formulir & durasi</span>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-circle">2</div>
                <div class="step-info">
                    <strong>Persetujuan Pemilik</strong>
                    <span>Verifikasi oleh Pemilik</span>
                </div>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-circle">3</div>
                <div class="step-info">
                    <strong>Pembayaran & Check-In</strong>
                    <span>Pembayaran aman</span>
                </div>
            </div>
        </div>

        <div class="booking-layout">
            {{-- Form Utama --}}
            <div class="booking-main">
                <div class="booking-card">
                    <h2>Informasi Penyewa & Periode Sewa</h2>

                    <form action="{{ route('pencari.booking.store', $kos->id) }}" method="POST">
                        @csrf

                        <div class="form-section">
                            <h3><i class="fa-solid fa-calendar-alt"></i> Waktu Masuk & Durasi Sewa</h3>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label>Tanggal Mulai Masuk (Check-In) *</label>
                                    <input type="date" name="tanggal_mulai" min="{{ date('Y-m-d') }}"
                                        value="{{ old('tanggal_mulai') }}" required>
                                </div>
                                <div class="form-group">
                                    <label>Pilihan Durasi Sewa *</label>
                                    <select name="durasi_bulan" required>
                                        <option value="1">1 Bulan</option>
                                        <option value="3">3 Bulan</option>
                                        <option value="6">6 Bulan</option>
                                        <option value="12">1 Tahun</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fa-solid fa-user"></i> Data Diri Penyewa</h3>
                            <div class="form-grid-2">
                                <div class="form-group">
                                    <label>Nama Lengkap</label>
                                    <input type="text" value="{{ Auth::user()->name }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" value="{{ Auth::user()->email }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label>No. WhatsApp Aktif *</label>
                                    <input type="text" name="no_hp" placeholder="081234567890" required>
                                </div>
                                <div class="form-group">
                                    <label>Catatan Tambahan (Opsional)</label>
                                    <input type="text" name="catatan" placeholder="Contoh: Bawa motor matic...">
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Kirim Pengajuan Booking Sekarang <i
                                    class="fa-solid fa-arrow-right"></i></button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Sidebar Ringkasan --}}
            <aside class="booking-sidebar">
                <div class="summary-card">
                    <div class="summary-image">
                        @if ($kos->foto)
                            <img src="{{ asset('storage/' . $kos->foto) }}" alt="{{ $kos->nama_kos }}">
                        @else
                            <div class="img-placeholder"><i class="fa-solid fa-house"></i></div>
                        @endif
                        <span class="badge-kategori">Khusus {{ $kos->kategori }}</span>
                    </div>
                    <div class="summary-content">
                        <h3>{{ $kos->nama_kos }}</h3>
                        <p class="address"><i class="fa-solid fa-location-dot"></i> {{ Str::limit($kos->alamat, 40) }}
                        </p>
                        <div class="summary-price">
                            <small>Harga Sewa</small>
                            <strong>Rp {{ number_format($kos->harga, 0, ',', '.') }} <small>/ bln</small></strong>
                        </div>
                    </div>
                </div>

                <div class="total-card">
                    <h3>Rincian Pembayaran</h3>
                    <div class="total-row">
                        <span>Total Pengajuan</span>
                        <strong id="total-harga">Rp {{ number_format($kos->harga, 0, ',', '.') }}</strong>
                    </div>
                    <p class="note">*Total akan dihitung otomatis berdasarkan durasi yang dipilih.</p>
                </div>
            </aside>
        </div>
    </div>

    <script>
        // Script untuk menghitung total harga otomatis (opsional, jika ingin real-time)
        document.addEventListener('DOMContentLoaded', function() {
            const hargaBulanan = {{ $kos->harga }};
            const durasiSelect = document.querySelector('select[name="durasi_bulan"]');
            const totalHarga = document.getElementById('total-harga');

            durasiSelect.addEventListener('change', function() {
                const durasi = parseInt(this.value);
                const total = hargaBulanan * durasi;
                totalHarga.textContent = 'Rp ' + total.toLocaleString('id-ID');
            });
        });
    </script>
</x-app-layout>


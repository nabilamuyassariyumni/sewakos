<x-app-layout>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pencari/detail-kos.css') }}">

    @include('pencari.components.navbar')

    <main class="detail-container">

        {{-- Breadcrumb --}}
        <div class="detail-breadcrumb">
            <a href="{{ route('dashboard.pencari') }}">Beranda</a>
            <span>/</span>
            <a href="{{ route('pencari.kos.index') }}">{{ $kos->nama_kos }}</a>
            <span>/</span>
            <span>Detail Kos</span>
        </div>

        {{-- Header: Badge, Judul, Favorit --}}
        <div class="detail-header">
            <div class="detail-header-left">
                <span class="detail-category">{{ $kos->kategori }}</span>
                @if ($kos->tersedia)
                    @php
                        // Hitung sisa kamar: jumlah_kamar - jumlah booking lunas
                        $bookingLunas = \App\Models\Booking::where('kos_id', $kos->id)
                            ->where('status_pembayaran', 'berhasil')
                            ->count();
                        $sisaKamar = $kos->jumlah_kamar - $bookingLunas;
                    @endphp
                    @if ($sisaKamar > 0)
                        <span class="detail-sisa-kamar">
                            <i class="fa-solid fa-circle"></i> Sisa {{ $sisaKamar }} Kamar Lagi
                        </span>
                    @else
                        <span class="detail-sisa-kamar" style="background: #FEE2E2; color: #DC2626;">
                            <i class="fa-solid fa-circle"></i> Kamar Penuh
                        </span>
                    @endif
                @endif
            </div>
            <form action="{{ route('pencari.favorit.toggle', $kos->id) }}" method="POST" class="detail-favorit-form">
                @csrf
                <button type="submit" class="btn-favorit">
                    @if (Auth::user()->favorit()->where('kos_id', $kos->id)->exists())
                        <i class="fa-solid fa-heart" style="color: #ef4444;"></i> Tersimpan
                    @else
                        <i class="fa-regular fa-heart"></i> Simpan
                    @endif
                </button>
            </form>
        </div>

        <h1 class="detail-title">{{ $kos->nama_kos }}</h1>

        {{-- Galeri Foto --}}
        <div class="detail-galeri">
            <div class="galeri-utama">
                @if ($kos->foto)
                    <img src="{{ asset('storage/' . $kos->foto) }}" alt="{{ $kos->nama_kos }}">
                @else
                    <div class="galeri-placeholder"><i class="fa-solid fa-house"></i> Foto belum tersedia</div>
                @endif
            </div>
            <div class="galeri-samping">
                <div class="galeri-item">
                    <div class="galeri-placeholder"><i class="fa-solid fa-image"></i></div>
                </div>
                <div class="galeri-item">
                    <div class="galeri-placeholder"><i class="fa-solid fa-image"></i></div>
                </div>
                <div class="galeri-item">
                    <div class="galeri-placeholder"><i class="fa-solid fa-image"></i></div>
                </div>
                <div class="galeri-item">
                    <div class="galeri-placeholder"><i class="fa-solid fa-image"></i></div>
                </div>
            </div>
        </div>

        <div class="detail-layout">
            {{-- KONTEN KIRI --}}
            <div class="detail-main">

                {{-- Tentang Kos --}}
                <section class="detail-card">
                    <h2><i class="fa-solid fa-building"></i> Tentang {{ $kos->nama_kos }}</h2>
                    <p class="detail-desc">{{ $kos->deskripsi ?: 'Belum ada deskripsi untuk kos ini.' }}</p>
                    <p class="detail-alamat"><i class="fa-solid fa-location-dot"></i> {{ $kos->alamat }}</p>
                </section>

                {{-- Fasilitas Kamar Pribadi --}}
                <section class="detail-card">
                    <h2><i class="fa-solid fa-bed"></i> Fasilitas Kamar Pribadi</h2>
                    <p class="detail-sub">Seluruh perlengkapan kamar dirancang berkualitas dan siap pakai.</p>
                    <div class="fasilitas-grid">
                        @forelse ($fasilitas as $item)
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon"><i class="fa-solid fa-check"></i></div>
                                <div>
                                    <strong>{{ $item }}</strong>
                                </div>
                            </div>
                        @empty
                            <p class="detail-empty">Belum ada informasi fasilitas kamar.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Fasilitas Bersama --}}
                <section class="detail-card">
                    <h2><i class="fa-solid fa-users"></i> Fasilitas Bersama & Gedung</h2>
                    <p class="detail-sub">Fasilitas penunjang harian tanpa biaya tambahan.</p>
                    <div class="fasilitas-grid">
                        @forelse ($fasilitasUmum as $item)
                            <div class="fasilitas-card">
                                <div class="fasilitas-icon"><i class="fa-solid fa-check"></i></div>
                                <div>
                                    <strong>{{ $item }}</strong>
                                </div>
                            </div>
                        @empty
                            <p class="detail-empty">Belum ada informasi fasilitas umum.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Aturan Kos --}}
                <section class="detail-card">
                    <h2><i class="fa-solid fa-clipboard-list"></i> Tata Tertib & Aturan Kos</h2>
                    @if (count($aturan) > 0)
                        <ul class="aturan-list">
                            @foreach ($aturan as $item)
                                <li><i class="fa-solid fa-circle-check"></i> {{ $item }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="detail-empty">Belum ada informasi aturan kos.</p>
                    @endif
                </section>

                {{-- Peta Lokasi --}}
                <section class="detail-card">
                    <h2><i class="fa-solid fa-map-location-dot"></i> Jarak & Aksesibilitas Kampus</h2>
                    <div class="peta-wrapper">
                        <iframe width="100%" height="300" style="border:0; border-radius: 12px;" loading="lazy"
                            allowfullscreen referrerpolicy="no-referrer-when-downgrade"
                            src="https://maps.google.com/maps?q={{ urlencode($kos->alamat) }}&t=&z=15&ie=UTF8&iwloc=&output=embed">
                        </iframe>
                    </div>
                    <p class="detail-alamat" style="margin-top: 12px;"><i class="fa-solid fa-location-dot"></i>
                        {{ $kos->alamat }}</p>
                </section>

            </div>

            {{-- SIDEBAR KANAN (Booking Card) --}}
            {{-- SIDEBAR KANAN --}}
            <aside class="detail-sidebar">

                {{-- 1. INFO PEMILIK (Dipindah ke atas) --}}
                <div class="owner-card">
                    <h3>Informasi Pemilik</h3>
                    <div class="owner-info">
                        <div class="owner-avatar">{{ strtoupper(substr($kos->pemilik->name ?? 'P', 0, 1)) }}</div>
                        <div>
                            <strong>{{ $kos->pemilik->name ?? 'Pemilik Kos' }}</strong>
                            <span>Pemilik Kos</span>
                        </div>
                    </div>
                </div>

                {{-- 2. CARD BOOKING (Harga Sewa) --}}
                <div class="booking-card">
                    <span class="booking-label">Harga Sewa</span>
                    <div class="booking-price">Rp {{ number_format($kos->harga, 0, ',', '.') }} <small>/ bulan</small>
                    </div>

                    {{-- Form untuk tampilan saja (bukan untuk submit) --}}
                    <div class="booking-group">
                        <label for="durasi-sewa">Pilih Lama Sewa</label>
                        <select id="durasi-sewa" class="booking-input" data-monthly-price="{{ (int) $kos->harga }}">
                            <option value="1">1 Bulan</option>
                            <option value="3">3 Bulan</option>
                            <option value="6">6 Bulan</option>
                            <option value="12">1 Tahun</option>
                        </select>
                    </div>

                    <div class="booking-group">
                        <label for="tanggal-mulai">Tanggal Mulai Sewa</label>
                        <input type="date" id="tanggal-mulai" class="booking-input" min="{{ date('Y-m-d') }}">
                    </div>

                    <div class="booking-total">
                        <span>Total Biaya Sewa</span>
                        <strong id="total-harga-sewa">Rp{{ number_format($kos->harga, 0, ',', '.') }}</strong>
                        <small id="rincian-harga-sewa">Rp{{ number_format($kos->harga, 0, ',', '.') }} × 1
                            bulan</small>
                    </div>

                    <div class="booking-status {{ $kos->tersedia ? 'tersedia' : 'penuh' }}">
                        {{ $kos->tersedia ? 'Tersedia' : 'Tidak Tersedia' }}
                    </div>

                    {{-- TOMBOL LINK (BUKAN FORM) --}}
                    @if ($kos->tersedia)
                        <a href="{{ route('pencari.booking.create', $kos->id) }}" class="btn-booking"
                            id="btn-ajukan">
                            <i class="fa-solid fa-calendar-check"></i> Ajukan Booking Sekarang
                        </a>
                    @else
                        <button class="btn-booking" disabled>
                            <i class="fa-solid fa-ban"></i> Kamar Penuh
                        </button>
                    @endif
                </div>
            </aside>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logika kalkulasi harga
            const dropdownDurasi = document.getElementById('durasi-sewa');
            const totalHarga = document.getElementById('total-harga-sewa');
            const rincianHarga = document.getElementById('rincian-harga-sewa');

            if (dropdownDurasi && totalHarga && rincianHarga) {
                const hargaBulanan = Number(dropdownDurasi.dataset.monthlyPrice);

                function hitungTotalHarga() {
                    const durasi = Number(dropdownDurasi.value);
                    const total = hargaBulanan * durasi;
                    const formatRupiah = new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    });
                    totalHarga.textContent = formatRupiah.format(total);
                    rincianHarga.textContent = formatRupiah.format(hargaBulanan) + ' × ' + durasi + ' bulan';
                }

                dropdownDurasi.addEventListener('change', hitungTotalHarga);
                hitungTotalHarga();
            }

            // LOGIKA BARU: Bawa data ke halaman form
            const btnAjukan = document.getElementById('btn-ajukan');
            if (btnAjukan) {
                btnAjukan.addEventListener('click', function(e) {
                    e.preventDefault(); // Cegah link langsung terbuka

                    const durasi = document.getElementById('durasi-sewa').value;
                    const tanggal = document.getElementById('tanggal-mulai').value;

                    // Ambil URL dasar
                    let url = this.getAttribute('href');

                    // Tambahkan parameter
                    url += `?durasi_bulan=${durasi}&tanggal_mulai=${tanggal}`;

                    // Pindah halaman
                    window.location.href = url;
                });
            }
        });
    </script>
</x-app-layout>

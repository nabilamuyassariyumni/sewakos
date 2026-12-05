<x-app-layout>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pencari/favorit.css') }}">

    <div class="pencari-dashboard">
        {{-- NAVBAR --}}
        @include('pencari.components.navbar')

        <main class="sewa-container">

            {{-- HEADER FAVORIT --}}
            <div class="favorit-header">
                <span class="badge-tersimpan">{{ $favorit->count() }} Kos Tersimpan</span>
                <h1>Kos Favorit Tersimpan</h1>
            </div>

            {{-- GRID KOS FAVORIT --}}
            <div class="listing-grid-modern">
                @forelse ($favorit as $item)
                    <article class="kos-card-modern">
                        <div class="card-image">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_kos }}">
                            @else
                                <div class="no-image"><i class="fa-solid fa-house"></i></div>
                            @endif

                            <div class="badges-top-left">
                                <span class="badge-kategori">Khusus {{ $item->kategori }}</span>
                                <span class="badge-rekomendasi">Rekomendasi</span>
                            </div>

                            {{-- Tombol Hati (Hapus dari Favorit) --}}
                            <form action="{{ route('pencari.favorit.toggle', $item->id) }}" method="POST"
                                class="favorite-form">
                                @csrf
                                <button type="submit" class="btn-heart">
                                    <i class="fa-solid fa-heart" style="color: #ef4444;"></i>
                                </button>
                            </form>

                            <div class="badge-status-bottom">
                                @if ($item->tersedia)
                                    <span class="status-pill available"><i class="fa-solid fa-circle"></i> Tersedia
                                        (Sisa {{ rand(1, 3) }} Kamar)
                                    </span>
                                @else
                                    <span class="status-pill unavailable"><i class="fa-solid fa-circle"></i> Kamar Penuh
                                        (Waiting List)</span>
                                @endif
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="card-title-row">
                                <h3>{{ $item->nama_kos }}</h3>
                                <span class="rating"><i class="fa-solid fa-star"></i> 4.9 <small>(42)</small></span>
                            </div>
                            <p class="address"><i class="fa-solid fa-location-dot"></i>
                                {{ Str::limit($item->alamat, 45) }}</p>

                            <div class="facility-icons">
                                <span><i class="fa-solid fa-wifi"></i> Wi-Fi</span>
                                <span><i class="fa-solid fa-snowflake"></i> AC</span>
                                <span><i class="fa-solid fa-bed"></i> KM Dalam</span>
                            </div>

                            <div class="price-info-box">
                                <div class="price-left">
                                    <small>Biaya Sewa</small>
                                    <strong>Rp {{ number_format($item->harga, 0, ',', '.') }} <small>/
                                            bln</small></strong>
                                </div>
                                <div class="price-right">
                                    <span class="badge-bebas">Bebas Air & Sampah</span>
                                </div>
                            </div>

                            <div class="card-footer-actions">
                                <a href="{{ route('pencari.kos.detail', $item->id) }}" class="btn-detail-modern">Lihat
                                    Detail</a>
                                @if ($item->tersedia)
                                    <a href="{{ route('pencari.kos.detail', $item->id) }}" class="btn-ajukan">Ajukan
                                        Booking</a>
                                @else
                                    <button class="btn-waiting" disabled><i class="fa-solid fa-clock"></i> Waiting
                                        List</button>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        <i class="fa-regular fa-heart"></i>
                        <h3>Belum Ada Kos Favorit</h3>
                        <p>Kamu belum menyukai kos apa pun. Mulai cari kos impianmu!</p>
                        <a href="{{ route('pencari.kos.index') }}" class="btn-primary">Cari Kos Sekarang</a>
                    </div>
                @endforelse
            </div>

            {{-- REKOMENDASI KOS SERUPA --}}
            @if ($rekomendasi->count() > 0)
                <section class="rekomendasi-section">
                    <div class="rekomendasi-header">
                        <div>
                            <h2>Rekomendasi Kos Serupa di Sekitar Kampus</h2>
                            <p>Pilihan favorit mahasiswa UNAD & PNP lainnya dengan kriteria serupa yang mungkin kamu
                                sukai.</p>
                        </div>
                        <a href="{{ route('pencari.kos.index') }}" class="link-semua">Lihat Semua Rekomendasi <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>

                    <div class="rekomendasi-grid">
                        @foreach ($rekomendasi as $rek)
                            <div class="rekomendasi-card">
                                <div class="rek-image">
                                    @if ($rek->foto)
                                        <img src="{{ asset('storage/' . $rek->foto) }}" alt="{{ $rek->nama_kos }}">
                                    @else
                                        <div class="no-image"><i class="fa-solid fa-house"></i></div>
                                    @endif
                                    <span class="badge-kategori-small">{{ $rek->kategori }}</span>
                                </div>
                                <div class="rek-content">
                                    <div class="rek-header">
                                        <span class="status-sisa"><i class="fa-solid fa-circle"></i> Sisa
                                            {{ rand(1, 3) }} Kamar</span>
                                        <span class="rating-small"><i class="fa-solid fa-star"></i> 4.8</span>
                                    </div>
                                    <h3>{{ $rek->nama_kos }}</h3>
                                    <p class="address"><i class="fa-solid fa-location-dot"></i>
                                        {{ Str::limit($rek->alamat, 35) }}</p>
                                    <div class="rek-footer">
                                        <strong>Rp {{ number_format($rek->harga, 0, ',', '.') }}
                                            <small>/bln</small></strong>
                                        <form action="{{ route('pencari.favorit.toggle', $rek->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-simpan"><i
                                                    class="fa-regular fa-heart"></i> Simpan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

        </main>

        {{-- FOOTER --}}
        <footer class="main-footer">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo"><i class="fa-solid fa-house-chimney"></i> SewaKos</div>
                    <p>Platform pencarian kos terpadu, higienis, dan transparan untuk civitas akademika Universitas
                        Andalas & Politeknik Negeri Padang.</p>
                </div>
                <div class="footer-col">
                    <h4>Area Kampus</h4>
                    <a href="#">Gerbang Utama UNAD Limau Manis</a>
                    <a href="#">Simpang Pasar Baru & Kurunji</a>
                    <a href="#">Kawasan Kampus PNP Limau Manis</a>
                    <a href="#">Bandar Buat & Sekitarnya</a>
                </div>
                <div class="footer-col">
                    <h4>Kategori Kos</h4>
                    <a href="#">Kos Khusus Putra</a>
                    <a href="#">Kos Khusus Putri</a>
                    <a href="#">Kos Eksklusif / AC</a>
                    <a href="#">Kos Kamar Mandi Dalam</a>
                </div>
                <div class="footer-col">
                    <h4>Pusat Bantuan</h4>
                    <p>WhatsApp Admin: +62 812-3456-7890</p>
                    <p>Email: bantuan@sewakos-padang.id</p>
                    <p>Posko Layanan: Limau Manis, Pauh, Kota Padang</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} SewaKos Padang (UNAD & PNP). Seluruh hak cipta dilindungi undang-undang.
                </p>
                <div class="footer-links">
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="#">Kebijakan Privasi</a>
                </div>
            </div>
        </footer>

    </div>
</x-app-layout>

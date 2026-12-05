<x-app-layout>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pencari/dashboard-pencari.css') }}">

    <div class="pencari-dashboard">

        {{-- 1. NAVBAR MODERN --}}
        @include('pencari.components.navbar')

        {{-- 2. MAIN CONTENT --}}

        <main class="sewa-container">

            {{-- 2. HERO BANNER MODERN --}}
            <section class="hero-section">
                <div class="hero-content">
                    <div class="hero-tags">
                        <span class="tag-user">Halo, {{ Auth::user()->name }}</span>
                    </div>
                    <h1>Temukan Kos Impianmu di <span>SewaKos</span></h1>
                    <p>Cari kos terbaik dengan mudah, cepat, dan terpercaya untuk kebutuhan tempat tinggalmu di sekitar
                        kampus UNAD Limau Manis & Politeknik Negeri Padang.</p>

                    <form action="{{ route('pencari.kos.index') }}" method="GET" class="hero-search-form">
                        <i class="fas fa-search"></i>
                        <input type="text" name="keyword" id="heroSearchInput"
                            placeholder="Cari nama kos, area kampus, atau fasilitas..."
                            value="{{ request('keyword') }}">
                        <button type="submit">Cari Kos</button>
                    </form>

                    <div class="hero-quick-links">
                        <span>Rekomendasi Cepat:</span>
                        <a href="#"><i class="fa-solid fa-bolt"></i> Gerbang Utama UNAD</a>
                        <a href="#"><i class="fa-solid fa-store"></i> Pasar Baru Pauh</a>
                        <a href="#"><i class="fa-solid fa-graduation-cap"></i> Politeknik (PNP)</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80"
                        alt="Kos">
                    <div class="hero-image-overlay">
                        <span class="badge-verified"><i class="fa-solid fa-circle-check"></i> 100% Terverifikasi
                            Kampus</span>
                        <h3>Kawasan Asri & Nyaman Limau Manis</h3>
                        <p>Pilihan Utama Ribuan Mahasiswa UNAD & PNP</p>
                    </div>
                </div>
            </section>

            {{-- 3. MAIN CONTENT (Filter + Daftar Kos) --}}
            <section class="main-layout">

                {{-- SIDEBAR FILTER --}}
                <aside class="filter-sidebar">
                    <div class="filter-header">
                        <h2><i class="fa-solid fa-sliders"></i> Filter Pencarian</h2>
                        <a href="{{ route('pencari.kos.index') }}" class="reset-link">Reset Filter</a>
                    </div>

                    <form action="{{ route('pencari.kos.index') }}" method="GET" id="filterForm">
                        <input type="hidden" name="keyword" value="{{ request('keyword') }}">

                        {{-- Kategori (Multi-select dengan efek visual) --}}
                        <div class="filter-group">
                            <label>Kategori Kos</label>
                            <div class="category-buttons">
                                @php
                                    $kategoriDipilih = (array) request('kategori', []);
                                @endphp

                                <label class="category-label {{ in_array('Putra', $kategoriDipilih) ? 'active' : '' }}">
                                    <input type="checkbox" name="kategori[]" value="Putra"
                                        {{ in_array('Putra', $kategoriDipilih) ? 'checked' : '' }}> Putra
                                </label>
                                <label class="category-label {{ in_array('Putri', $kategoriDipilih) ? 'active' : '' }}">
                                    <input type="checkbox" name="kategori[]" value="Putri"
                                        {{ in_array('Putri', $kategoriDipilih) ? 'checked' : '' }}> Putri
                                </label>
                                <label
                                    class="category-label {{ in_array('Campur', $kategoriDipilih) ? 'active' : '' }}">
                                    <input type="checkbox" name="kategori[]" value="Campur"
                                        {{ in_array('Campur', $kategoriDipilih) ? 'checked' : '' }}> Campur
                                </label>
                                <label
                                    class="category-label {{ in_array('Pasutri/Keluarga', $kategoriDipilih) ? 'active' : '' }}">
                                    <input type="checkbox" name="kategori[]" value="Pasutri/Keluarga"
                                        {{ in_array('Pasutri/Keluarga', $kategoriDipilih) ? 'checked' : '' }}> Pasutri
                                </label>
                            </div>
                        </div>

                        {{-- Harga (Bisa Diketik) --}}
                        <div class="filter-group">
                            <label>Rentang Harga (Bulan)</label>
                            <div class="price-inputs">
                                <div>
                                    <small>Harga Min</small>
                                    <input type="number" name="harga_min" value="{{ request('harga_min') }}"
                                        placeholder="400000" min="0" step="50000">
                                </div>
                                <div>
                                    <small>Harga Maks</small>
                                    <input type="number" name="harga_max" value="{{ request('harga_max') }}"
                                        placeholder="2500000" min="0" step="50000">
                                </div>
                            </div>
                            <small class="price-hint">
                                <i class="fa-solid fa-circle-info"></i> Ketik angka tanpa titik (contoh: 500000)
                            </small>
                        </div>

                        {{-- Fasilitas --}}
                        <div class="filter-group">
                            <label>Fasilitas Kos</label>
                            <div class="facility-checkboxes">
                                <label class="checkbox-custom"><input type="checkbox" name="fasilitas[]" value="Wi-Fi"
                                        {{ in_array('Wi-Fi', request('fasilitas', [])) ? 'checked' : '' }}>
                                    Wi-Fi</label>
                                <label class="checkbox-custom"><input type="checkbox" name="fasilitas[]" value="AC"
                                        {{ in_array('AC', request('fasilitas', [])) ? 'checked' : '' }}> AC</label>
                                <label class="checkbox-custom"><input type="checkbox" name="fasilitas[]"
                                        value="KM Dalam"
                                        {{ in_array('KM Dalam', request('fasilitas', [])) ? 'checked' : '' }}> KM
                                    Dalam</label>
                                <label class="checkbox-custom"><input type="checkbox" name="fasilitas[]" value="Parkir"
                                        {{ in_array('Parkir', request('fasilitas', [])) ? 'checked' : '' }}>
                                    Parkir</label>
                            </div>
                        </div>

                        {{-- Ketersediaan --}}
                        <div class="filter-group availability-toggle">
                            <label>Hanya Kamar Kosong</label>
                            <label class="toggle-switch">
                                <input type="checkbox" name="tersedia" value="1"
                                    {{ request('tersedia') ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <button type="submit" class="btn-apply-filter">Terapkan Filter</button>
                        <button type="button" class="btn-reset-bottom"
                            onclick="window.location.href='{{ route('pencari.kos.index') }}'">Reset Pilihan</button>
                    </form>
                </aside>

                {{-- DAFTAR KOS --}}
                <div class="listing-area">

                    {{-- Header Daftar --}}
                    <div class="listing-header">
                        <div>
                            <h2>Daftar Kos di Sekitar UNAND & PNP</h2>
                            <p>Menampilkan {{ $kos->count() }} dari {{ $kos->total() }} kos terverifikasi tersedia</p>
                        </div>

                        {{-- TAMBAHAN: Dropdown Sorting --}}
                        <div class="sort-dropdown">
                            <label for="sort">Urutkan:</label>
                            <select id="sort" onchange="window.location.href = this.value">
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'terbaru']) }}"
                                    {{ request('sort') == 'terbaru' || !request('sort') ? 'selected' : '' }}>Terbaru
                                </option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'termurah']) }}"
                                    {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'termahal']) }}"
                                    {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
                            </select>
                        </div>
                    </div>

                    {{-- Filter Aktif (Chips) --}}
                    @if (request('kategori') || request('fasilitas') || request('harga_min') || request('harga_max'))
                        <div class="active-filters">
                            <span>Filter Aktif:</span>
                            @if (request('kategori'))
                                @foreach ((array) request('kategori') as $kat)
                                    <a href="{{ request()->fullUrlWithQuery(['kategori' => array_diff((array) request('kategori'), [$kat])]) }}"
                                        class="chip">{{ $kat }} <i class="fa-solid fa-xmark"></i></a>
                                @endforeach
                            @endif
                            @if (request('harga_min') || request('harga_max'))
                                <a href="{{ request()->fullUrlWithoutQuery(['harga_min', 'harga_max']) }}"
                                    class="chip">Harga <i class="fa-solid fa-xmark"></i></a>
                            @endif
                            @foreach ((array) request('fasilitas', []) as $fas)
                                <a href="{{ request()->fullUrlWithoutQuery(['fasilitas']) }}"
                                    class="chip">{{ $fas }} <i class="fa-solid fa-xmark"></i></a>
                            @endforeach
                            <a href="{{ route('pencari.kos.index') }}" class="clear-all">Bersihkan Semua</a>
                        </div>
                    @endif

                    {{-- Grid Card Kos --}}
                    <div class="listing-grid-modern">
                        @forelse ($kos as $item)
                            <article class="kos-card-modern">
                                <div class="card-image">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                            alt="{{ $item->nama_kos }}">
                                    @else
                                        <div class="no-image"><i class="fa-solid fa-house"></i></div>
                                    @endif

                                    <div class="badges-top-left">
                                        <span class="badge-rekomendasi">Rekomendasi</span>
                                        <span class="badge-kategori">Khusus {{ $item->kategori }}</span>
                                    </div>

                                    <form action="{{ route('pencari.favorit.toggle', $item->id) }}" method="POST"
                                        class="favorite-form">
                                        @csrf
                                        <button type="submit" class="btn-heart">
                                            @if (Auth::user()->favorit()->where('kos_id', $item->id)->exists())
                                                <i class="fa-solid fa-heart" style="color: #ef4444;"></i>
                                            @else
                                                <i class="fa-regular fa-heart"></i>
                                            @endif
                                        </button>
                                    </form>
                                </div>

                                <div class="card-body">
                                    @php
                                        $sisaKamar = $item->jumlah_kamar - $item->bookings_count;
                                    @endphp
                                    <div class="status-sisa-kamar">
                                        @if ($sisaKamar > 0)
                                            <span class="dot-green"></span> Tersedia (Sisa {{ $sisaKamar }} Kamar)
                                        @else
                                            <span class="dot-red"></span> <span style="color: #DC2626;">Kamar
                                                Penuh</span>
                                        @endif
                                    </div>
                                    <h3>{{ $item->nama_kos }}</h3>
                                    <p class="address"><i class="fa-solid fa-location-dot"></i>
                                        {{ Str::limit($item->alamat, 40) }}</p>

                                    <div class="facility-icons">
                                        <span><i class="fa-solid fa-wifi"></i> Wi-Fi</span>
                                        <span><i class="fa-solid fa-snowflake"></i> AC</span>
                                        <span><i class="fa-solid fa-bed"></i> KM Dalam</span>
                                    </div>

                                    <div class="card-footer">
                                        <div class="price">
                                            <small>Harga Sewa</small>
                                            <strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong> <small>/
                                                bln</small>
                                        </div>
                                        <a href="{{ route('pencari.kos.detail', $item->id) }}"
                                            class="btn-detail-modern">Lihat Detail</a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state">
                                <i class="fa-solid fa-house-circle-xmark"></i>
                                <h3>Kos Tidak Ditemukan</h3>
                                <p>Belum ada kos yang sesuai dengan pencarian atau filter kamu.</p>
                                <a href="{{ route('pencari.kos.index') }}" class="btn-primary">Tampilkan Semua
                                    Kos</a>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    <div class="pagination-wrapper">
                        {{ $kos->links() }}
                    </div>
                </div>
            </section>

            {{-- FOOTER MODERN --}}
            <footer class="main-footer">
                <div class="footer-grid">
                    <div class="footer-col">
                        <div class="footer-logo"><i class="fa-solid fa-house-chimney"></i> SewaKos</div>
                        <p>Platform pencarian kos terpadu, higienis, dan transparan untuk civitas akademika Universitas
                            Andalas & Politeknik Negeri Padang.</p>
                    </div>
                    <div class="footer-col">
                        <h4>Area Kampus</h4>
                        <a href="#">Gerbang Utama UNAND Limau Manis</a>
                        <a href="#">Simpang Pasar Baru & Kuranji</a>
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
                    <p>&copy; {{ date('Y') }} SewaKos Padang (UNAND & PNP). Seluruh hak cipta dilindungi
                        undang-undang.</p>
                    <div class="footer-links">
                        <a href="#">Syarat & Ketentuan</a>
                        <a href="#">Kebijakan Privasi</a>
                    </div>
                </div>
            </footer>

        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil semua label kategori
            const categoryLabels = document.querySelectorAll('.category-label');

            categoryLabels.forEach(label => {
                // Cek jika checkbox sudah dicentang dari server (misal saat reload)
                const checkbox = label.querySelector('input[type="checkbox"]');
                if (checkbox.checked) {
                    label.classList.add('active');
                }

                // Tambahkan event listener saat checkbox diubah
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        label.classList.add('active');
                    } else {
                        label.classList.remove('active');
                    }
                });
            });
        });
    </script>

</x-app-layout>

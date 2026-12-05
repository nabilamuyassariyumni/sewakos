<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Properti Kos Baru - SewaKos</title>

    <!-- Font dan ikon -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah Pemilik dan CSS halaman tambah kos -->
    <link rel="stylesheet" href="{{ asset('css/pemilik/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pemilik/kos-form.css') }}">
</head>

<body class="pemilik-body">
    @php
        $kategoriTerpilih = old('kategori', 'Putri');
        $fasilitasKamarList = [
            'AC Dingin', 'Kamar Mandi Dalam', 'Wi-Fi Cepat (Fiber)',
            'Springbed + Kasur', 'Meja & Kursi Belajar', 'Lemari Pakaian 2 Pintu',
            'Water Heater', 'Jendela Luar & Gorden', 'Ventilasi Alami',
            'Kamar Kosong', 'Kipas Angin', 'Meja'
        ];
        $fasilitasUmumList = [
            'Dapur Bersama + Gas', 'Kulkas Bersama', 'Parkir Motor Luas',
            'CCTV Keamanan 24 Jam', 'Dispenser Air Galon', 'Mesin Cuci Otomatis'
        ];
    @endphp

    <div class="pemilik-layout">
        <!-- Sidebar terpisah khusus Pemilik Kos -->
        @include('pemilik.components.sidebar')

        <div class="pemilik-main-wrap">
            <!-- Topbar Pemilik -->
            <header class="pemilik-topbar">
                <form action="{{ url('/pemilik/kos') }}" method="GET" class="pemilik-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" placeholder="Cari kos, penyewa, atau transaksi...">
                </form>

                <div class="pemilik-topbar-right">
                    <span class="pemilik-date-text">
                        <i class="fa-regular fa-calendar"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}
                    </span>

                    <a href="{{ route('profile.edit') }}" class="pemilik-icon-btn" title="Profil Pemilik">
                        <i class="fa-regular fa-user"></i>
                    </a>
                </div>
            </header>

            <main class="kos-container">
                <!-- Navigasi kembali & judul halaman -->
                <a href="{{ url('/pemilik/kos') }}" class="kos-back-link">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Data Kos
                </a>

                <div class="kos-page-header">
                    <h1>Tambah Properti Kos Baru</h1>
                    <p>Lengkapi data kos Anda untuk diverifikasi oleh tim SewaKos sebelum dipublikasikan ke pencari kos.</p>
                </div>

                @if ($errors->any())
                    <div class="kos-alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>Terdapat kesalahan pada formulir. Silakan periksa kembali kolom yang diisi.</span>
                    </div>
                @endif

                <form action="{{ route('pemilik.kos.store') }}" method="POST" enctype="multipart/form-data" id="formTambahKos">
                    @csrf

                    <!-- 1. Informasi Dasar Properti -->
                    <section class="kos-section-card">
                        <div class="kos-section-head">
                            <div class="kos-section-title-group">
                                <span class="kos-step-badge">1</span>
                                <div>
                                    <h2>Informasi Dasar Properti</h2>
                                    <p>Cantumkan nama properti dan kategori penghuni kos.</p>
                                </div>
                            </div>
                            <span class="kos-section-chip">Wajib Diisi</span>
                        </div>

                        <div class="kos-field-group">
                            <label for="nama_kos" class="kos-label">Nama Kos <span class="kos-req">*</span></label>
                            <input id="nama_kos"
                                   name="nama_kos"
                                   type="text"
                                   class="kos-input"
                                   value="{{ old('nama_kos') }}"
                                   placeholder="Contoh: Kost Putri Griya Andalas Asri"
                                   required>
                            <div class="kos-hint">Gunakan format yang mudah dikenali pencari kos (misalnya: Nama Kos + Kategori + Area).</div>
                            @error('nama_kos')
                                <div class="kos-error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="kos-field-group">
                            <label class="kos-label">Kategori / Tipe Penghuni <span class="kos-req">*</span></label>
                            <div class="kategori-cards-grid">
                                <label class="kategori-card-option">
                                    <input type="radio" name="kategori" value="Putri" {{ $kategoriTerpilih === 'Putri' ? 'checked' : '' }}>
                                    <span class="kategori-card-box"><i class="fa-solid fa-venus"></i> Khusus Putri</span>
                                </label>
                                <label class="kategori-card-option">
                                    <input type="radio" name="kategori" value="Putra" {{ $kategoriTerpilih === 'Putra' ? 'checked' : '' }}>
                                    <span class="kategori-card-box"><i class="fa-solid fa-mars"></i> Khusus Putra</span>
                                </label>
                                <label class="kategori-card-option">
                                    <input type="radio" name="kategori" value="Campur" {{ $kategoriTerpilih === 'Campur' ? 'checked' : '' }}>
                                    <span class="kategori-card-box"><i class="fa-solid fa-venus-mars"></i> Kos Campur</span>
                                </label>
                                <label class="kategori-card-option">
                                    <input type="radio" name="kategori" value="Pasutri/Keluarga" {{ $kategoriTerpilih === 'Pasutri/Keluarga' ? 'checked' : '' }}>
                                    <span class="kategori-card-box"><i class="fa-solid fa-people-roof"></i> Kos Keluarga</span>
                                </label>
                            </div>
                            @error('kategori')
                                <div class="kos-error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="kos-field-group">
                            <label for="deskripsi" class="kos-label">Deskripsi Kos &amp; Lingkungan Sekitar</label>
                            <textarea id="deskripsi"
                                      name="deskripsi"
                                      class="kos-textarea"
                                      placeholder="Jelaskan kondisi bangunan, keamanan lingkungan, akses jalan, dan kedekatan dengan kampus atau fasilitas umum...">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')
                                <div class="kos-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    <!-- 2. Lokasi & Alamat -->
                    <section class="kos-section-card">
                        <div class="kos-section-head">
                            <div class="kos-section-title-group">
                                <span class="kos-step-badge">2</span>
                                <div>
                                    <h2>Lokasi &amp; Alamat Properti</h2>
                                    <p>Pastikan alamat tertulis jelas agar mudah ditemukan calon penghuni.</p>
                                </div>
                            </div>
                            <span class="kos-section-chip">Lokasi</span>
                        </div>

                        <div class="kos-grid-2 kos-field-group">
                            <div>
                                <label for="kota_area" class="kos-label">Provinsi &amp; Kota</label>
                                <input id="kota_area"
                                       type="text"
                                       class="kos-input"
                                       value="Sumatera Barat • Kota Padang"
                                       readonly>
                            </div>

                            <div>
                                <label for="kecamatan_area" class="kos-label">Area / Kecamatan</label>
                                <select id="kecamatan_area" class="kos-select">
                                    <option value="Pauh">Pauh (Area Sekitar UNAND / Limau Manis)</option>
                                    <option value="Padang Timur">Padang Timur</option>
                                    <option value="Padang Barat">Padang Barat</option>
                                    <option value="Koto Tangah">Koto Tangah</option>
                                    <option value="Nanggalo">Nanggalo</option>
                                </select>
                            </div>
                        </div>

                        <div class="kos-field-group">
                            <label for="alamat" class="kos-label">Alamat Lengkap Sesuai Titik Antar / KTP <span class="kos-req">*</span></label>
                            <textarea id="alamat"
                                      name="alamat"
                                      class="kos-textarea"
                                      placeholder="Contoh: Jl. Dr. Moh. Hatta No. 423, Kelurahan Limau Manis Selatan, Kec. Pauh, Kota Padang, Sumatera Barat"
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="kos-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    <!-- 3. Fasilitas & Ketentuan Kos -->
                    <section class="kos-section-card">
                        <div class="kos-section-head">
                            <div class="kos-section-title-group">
                                <span class="kos-step-badge">3</span>
                                <div>
                                    <h2>Fasilitas &amp; Ketentuan Kos</h2>
                                    <p>Pilih fasilitas yang tersedia serta tuliskan aturan penghuni kos.</p>
                                </div>
                            </div>
                            <span class="kos-section-chip">Fasilitas &amp; Aturan</span>
                        </div>

                        <div class="fasilitas-sub-title"><i class="fa-solid fa-bed"></i> Fasilitas Kamar &amp; Umum</div>
                        <div class="fasilitas-grid-3">
                            @foreach (array_merge($fasilitasKamarList, $fasilitasUmumList) as $fas)
                                <label class="fasilitas-check-item">
                                    <input type="checkbox" class="js-fasilitas-cb" value="{{ $fas }}">
                                    <span>{{ $fas }}</span>
                                </label>
                            @endforeach
                        </div>

                        <div class="kos-field-group">
                            <label for="fasilitas" class="kos-label">Ringkasan Fasilitas (Tersimpan ke Database)</label>
                            <textarea id="fasilitas"
                                      name="fasilitas"
                                      class="kos-textarea"
                                      placeholder="Contoh: Wi-Fi, parkir motor, kamar mandi dalam">{{ old('fasilitas') }}</textarea>
                            <div class="kos-hint">Mencentang pilihan di atas akan otomatis menambahkan ke kolom fasilitas, atau Anda bisa mengetik langsung.</div>
                            @error('fasilitas')
                                <div class="kos-error-text">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="kos-field-group">
                            <label for="aturan" class="kos-label">Ketentuan &amp; Tata Tertib Lingkungan</label>
                            <textarea id="aturan"
                                      name="aturan"
                                      class="kos-textarea"
                                      placeholder="Contoh:&#10;1. Batas jam bertamu hingga pukul 21.00 WIB&#10;2. Menjaga kebersihan dan ketenangan lingkungan bersama">{{ old('aturan') }}</textarea>
                            @error('aturan')
                                <div class="kos-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    <!-- 4. Foto Properti & Bangunan -->
                    <section class="kos-section-card">
                        <div class="kos-section-head">
                            <div class="kos-section-title-group">
                                <span class="kos-step-badge">4</span>
                                <div>
                                    <h2>Foto Properti &amp; Bangunan</h2>
                                    <p>Unggah foto utama bangunan kos yang jelas dan pencahayaan baik.</p>
                                </div>
                            </div>
                            <span class="kos-section-chip">JPG, PNG, WEBP</span>
                        </div>

                        <div class="kos-upload-dropzone">
                            <div class="kos-upload-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                            <p>Pilih Foto Bangunan Kos Anda</p>
                            <small>Format JPG, PNG, atau WEBP • Maksimal 2 MB</small>
                            <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp,image/*">
                        </div>

                        <div class="kos-preview-box" id="fotoPreviewBox">
                            <img id="fotoPreviewImg" src="" alt="Preview Foto Kos">
                            <button type="button" class="btn-hapus-preview" id="btnHapusPreview">
                                <i class="fa-solid fa-trash"></i> Hapus Pilihan
                            </button>
                        </div>

                        @error('foto')
                            <div class="kos-error-text">{{ $message }}</div>
                        @enderror
                    </section>

                    <!-- 5. Detail Kamar & Harga Sewa -->
                    <section class="kos-section-card">
                        <div class="kos-section-head">
                            <div class="kos-section-title-group">
                                <span class="kos-step-badge">5</span>
                                <div>
                                    <h2>Detail Kamar &amp; Harga Sewa</h2>
                                    <p>Tentukan jumlah kamar, tarif sewa bulanan, dan status ketersediaan.</p>
                                </div>
                            </div>
                            <span class="kos-section-chip">Tarif &amp; Stok</span>
                        </div>

                        <div class="kos-grid-2">
                            <div class="kos-field-group">
                                <label for="jumlah_kamar" class="kos-label">Jumlah Total Kamar <span class="kos-req">*</span></label>
                                <div class="kos-input-affix">
                                    <input id="jumlah_kamar"
                                           name="jumlah_kamar"
                                           type="number"
                                           min="1"
                                           value="{{ old('jumlah_kamar', 1) }}"
                                           required>
                                    <span>Kamar</span>
                                </div>
                                @error('jumlah_kamar')
                                    <div class="kos-error-text">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="kos-field-group">
                                <label for="harga" class="kos-label">Tarif Dasar Sewa Bulanan <span class="kos-req">*</span></label>
                                <div class="kos-input-affix">
                                    <span>Rp</span>
                                    <input id="harga"
                                           name="harga"
                                           type="number"
                                           min="0"
                                           value="{{ old('harga') }}"
                                           placeholder="850000"
                                           required>
                                    <span>/ Bulan</span>
                                </div>
                                @error('harga')
                                    <div class="kos-error-text">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="kos-field-group">
                            <label for="tersedia" class="kos-label">Status Ketersediaan</label>
                            @php($tersediaLama = (string) old('tersedia', '1'))
                            <select id="tersedia" name="tersedia" class="kos-select" required>
                                <option value="1" {{ $tersediaLama === '1' ? 'selected' : '' }}>Tersedia</option>
                                <option value="0" {{ $tersediaLama === '0' ? 'selected' : '' }}>Tidak Tersedia</option>
                            </select>
                            @error('tersedia')
                                <div class="kos-error-text">{{ $message }}</div>
                            @enderror
                        </div>
                    </section>

                    <!-- Bar aksi bawah -->
                    <div class="kos-bottom-bar">
                        <span class="kos-bottom-note">
                            <i class="fa-regular fa-circle-check"></i>
                            Data kos akan masuk ke antrean verifikasi Admin setelah disimpan.
                        </span>

                        <div class="kos-bottom-buttons">
                            <a href="{{ url('/pemilik/kos') }}" class="btn-kos-batal">Batalkan</a>
                            <button type="submit" class="btn-kos-submit">
                                <span>Simpan Data Kos</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>

    <script>
        (function () {
            // Sinkronkan checkbox fasilitas dengan textarea "fasilitas" tanpa menimpa teks manual yang sudah ada
            const checkboxes = document.querySelectorAll('.js-fasilitas-cb');
            const fasilitasTextarea = document.getElementById('fasilitas');

            checkboxes.forEach((cb) => {
                cb.addEventListener('change', function () {
                    const currentItems = fasilitasTextarea.value
                        .split(',')
                        .map(s => s.trim())
                        .filter(Boolean);

                    if (this.checked && !currentItems.includes(this.value)) {
                        currentItems.push(this.value);
                    } else if (!this.checked) {
                        const idx = currentItems.indexOf(this.value);
                        if (idx !== -1) currentItems.splice(idx, 1);
                    }
                    fasilitasTextarea.value = currentItems.join(', ');
                });
            });

            // Preview gambar saat file foto dipilih
            const fotoInput = document.getElementById('foto');
            const previewBox = document.getElementById('fotoPreviewBox');
            const previewImg = document.getElementById('fotoPreviewImg');
            const btnHapus = document.getElementById('btnHapusPreview');

            if (fotoInput && previewBox && previewImg) {
                fotoInput.addEventListener('change', function () {
                    const file = this.files && this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        previewImg.src = e.target.result;
                        previewBox.classList.add('is-visible');
                    };
                    reader.readAsDataURL(file);
                });
            }

            if (btnHapus && fotoInput && previewBox && previewImg) {
                btnHapus.addEventListener('click', function () {
                    fotoInput.value = '';
                    previewImg.src = '';
                    previewBox.classList.remove('is-visible');
                });
            }
        })();
    </script>
</body>

</html>

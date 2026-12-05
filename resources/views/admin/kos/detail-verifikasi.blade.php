<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Verifikasi Kos | SewaKos</title>

    <!-- Font dan ikon -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS detail verifikasi kos -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/detail-verifikasi.css') }}">
</head>

<body class="admin-body">
    @php
        $statusVerif = strtolower($kos->status_verifikasi ?? 'menunggu');
        $statusClass = match ($statusVerif) {
            'disetujui' => 'is-disetujui',
            'ditolak' => 'is-ditolak',
            default => 'is-menunggu',
        };
    @endphp

    <div class="admin-layout">
        <!-- Sidebar terpisah khusus Admin -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar: pencarian, tanggal, notifikasi, dan profil -->
            <header class="admin-topbar">
                <form action="{{ route('admin.kos.index') }}" method="GET" class="admin-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" placeholder="Cari nama kos, pemilik, atau lokasi...">
                </form>

                <div class="admin-topbar-right">
                    <span class="admin-date-text">
                        <i class="fa-regular fa-calendar"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}
                    </span>

                    <a href="{{ route('admin.notifikasi.index') }}" class="admin-icon-btn" title="Notifikasi">
                        <i class="fa-regular fa-bell"></i>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="admin-icon-btn" title="Profil Admin">
                        <i class="fa-regular fa-user"></i>
                    </a>
                </div>
            </header>

            <main class="container">
                <!-- Tombol kembali ke daftar verifikasi -->
                <a href="{{ route('admin.kos.index') }}" class="back-link">
                    &larr; Kembali ke Daftar Verifikasi
                </a>

                <!-- Judul dan keterangan halaman -->
                <div class="header">
                    <h1>Detail Verifikasi Kos</h1>
                    <p>Periksa informasi kos sebelum memberikan persetujuan.</p>
                </div>

                <!-- Grid 2 kolom utama -->
                <div class="detail-main-grid">
                    <!-- Kolom kiri: Foto Kos & Informasi Kos -->
                    <div class="detail-col-stack">
                        <div class="card">
                            <h2 class="section-title">Foto Kos</h2>
                            @if ($kos->foto)
                                <img src="{{ asset('storage/' . $kos->foto) }}" alt="Foto {{ $kos->nama_kos }}" class="photo">
                            @else
                                <div class="no-photo">
                                    Foto kos belum tersedia.
                                </div>
                            @endif
                        </div>

                        <div class="card">
                            <h2 class="section-title">Informasi Kos</h2>
                            <div class="info">
                                <div class="info-label">Nama Kos</div>
                                <div class="info-value">{{ $kos->nama_kos }}</div>

                                <div class="info-label">Alamat</div>
                                <div class="info-value">{{ $kos->alamat }}</div>

                                <div class="info-label">Harga</div>
                                <div class="info-value">Rp {{ number_format($kos->harga, 0, ',', '.') }}</div>

                                <div class="info-label">Kategori</div>
                                <div class="info-value">{{ $kos->kategori }}</div>

                                <div class="info-label">Deskripsi</div>
                                <div class="info-value">{{ $kos->deskripsi ?: '-' }}</div>

                                <div class="info-label">Jumlah Kamar</div>
                                <div class="info-value">{{ $kos->jumlah_kamar }}</div>

                                <div class="info-label">Fasilitas</div>
                                <div class="info-value">{{ $kos->fasilitas ?: '-' }}</div>

                                <div class="info-label">Aturan Kos</div>
                                <div class="info-value">{{ $kos->aturan ?: '-' }}</div>

                                <div class="info-label">Ketersediaan</div>
                                <div class="info-value">{{ $kos->tersedia ? 'Tersedia' : 'Tidak tersedia' }}</div>

                                <div class="info-label">Status Verifikasi</div>
                                <div class="info-value">
                                    <span class="status {{ $statusClass }}">{{ ucfirst($statusVerif) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom kanan: Informasi Pemilik & Keputusan Verifikasi -->
                    <div class="detail-col-stack">
                        <div class="card">
                            <h2 class="section-title">Informasi Pemilik</h2>
                            <div class="info">
                                <div class="info-label">Nama Pemilik</div>
                                <div class="info-value">{{ $kos->pemilik->name ?? '-' }}</div>

                                <div class="info-label">Email Pemilik</div>
                                <div class="info-value">{{ $kos->pemilik->email ?? '-' }}</div>
                            </div>
                        </div>

                        @if ($statusVerif === 'menunggu')
                            <div class="card">
                                <h2 class="section-title">Keputusan Verifikasi</h2>
                                <p>Silakan tentukan apakah data kos ini layak ditampilkan kepada pencari kos.</p>

                                <div class="actions">
                                    <form action="{{ route('admin.kos.update', $kos->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menyetujui kos ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_verifikasi" value="disetujui">
                                        <button type="submit" class="btn btn-approve">Setujui Kos</button>
                                    </form>

                                    <form action="{{ route('admin.kos.update', $kos->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menolak kos ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_verifikasi" value="ditolak">
                                        <button type="submit" class="btn btn-reject">Tolak Kos</button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>

</html>

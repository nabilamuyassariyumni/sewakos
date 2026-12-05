<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kos Saya - SewaKos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pemilik/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kos.css') }}">
</head>

<body class="pemilik-body">
    @php
        $statusAktif = request('status', 'semua');
        $cariKos = request('cari', '');
    @endphp

    <div class="pemilik-wrapper">
        @include('pemilik.components.sidebar')

        <div class="pemilik-main">
            <header class="pemilik-topbar">
                <form
                    action="{{ \Illuminate\Support\Facades\Route::has('pemilik.booking.index') ? route('pemilik.booking.index') : '#' }}"
                    method="GET" class="topbar-search">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <input type="text" name="q" placeholder="Cari kamar, nama penyewa, nomor invoice...">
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
                        <h1>Data Kos Saya</h1>
                        <p>Kelola daftar properti kos, ketersediaan kamar, harga sewa, dan status verifikasi.</p>
                    </div>

                    <a href="{{ route('pemilik.kos.create') }}" class="btn-primary-add">
                        <i class="fa-solid fa-plus"></i> Tambah Kos Baru
                    </a>
                </div>

                @if (session('success'))
                    <div class="kos-alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="kos-alert kos-alert-error">
                        Data gagal diproses. Periksa kembali formulir.
                    </div>
                @endif

                <div class="filter-toolbar">
                    <div class="filter-pills">
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'semua', 'page' => null]) }}"
                            class="filter-pill {{ $statusAktif === 'semua' ? 'active' : '' }}">
                            Semua ({{ $semuaCount ?? $kos->count() }})
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui', 'page' => null]) }}"
                            class="filter-pill {{ $statusAktif === 'disetujui' ? 'active' : '' }}">
                            Aktif &amp; Terverifikasi ({{ $terverifikasiCount ?? 0 }})
                        </a>

                        <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu', 'page' => null]) }}"
                            class="filter-pill {{ $statusAktif === 'menunggu' ? 'active' : '' }}">
                            Menunggu Verifikasi ({{ $menungguVerifCount ?? 0 }})
                        </a>
                    </div>

                    <form action="{{ route('pemilik.kos.index') }}" method="GET" class="kos-search-box">
                        @if (request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <i class="fa-solid fa-magnifying-glass kos-search-icon"></i>
                        <input type="text" name="cari" value="{{ $cariKos }}"
                            placeholder="Cari nama kos atau alamat...">
                    </form>
                </div>

                <div class="kos-card-list">
                    @forelse ($kos as $item)
                        @php
                            $kategoriLower = strtolower($item->kategori ?? '');
                        @endphp

                        <article class="kos-item-card">
                            <div class="kos-card-main">
                                <div class="kos-thumb-wrap">
                                    @if ($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                            alt="Foto {{ $item->nama_kos }}" class="kos-thumb-img">
                                    @else
                                        <div class="kos-thumb-placeholder">
                                            <i class="fa-regular fa-building"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="kos-info-col">
                                    <div class="kos-badges-row">
                                        <span class="badge-kategori">
                                            @if (str_contains($kategoriLower, 'putri'))
                                                <i class="fa-solid fa-venus"></i>
                                            @elseif (str_contains($kategoriLower, 'putra'))
                                                <i class="fa-solid fa-mars"></i>
                                            @else
                                                <i class="fa-solid fa-venus-mars"></i>
                                            @endif
                                            {{ $item->kategori }}
                                        </span>

                                        @if ($item->status_verifikasi == 'menunggu')
                                            <span class="badge-status is-pending">
                                                <i class="fa-regular fa-clock"></i> Menunggu Verifikasi
                                            </span>
                                        @elseif ($item->status_verifikasi == 'disetujui')
                                            <span class="badge-status is-verified">
                                                <i class="fa-solid fa-circle-check"></i> Aktif &bull; Terverifikasi
                                            </span>
                                        @elseif ($item->status_verifikasi == 'ditolak')
                                            <span class="badge-status is-rejected">
                                                <i class="fa-solid fa-circle-xmark"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="badge-status is-pending">
                                                <i class="fa-regular fa-clock"></i> Belum Diverifikasi
                                            </span>
                                        @endif
                                    </div>

                                    <h2 class="kos-title">{{ $item->nama_kos }}</h2>

                                    <div class="kos-address">
                                        <i class="fa-solid fa-location-dot"></i>
                                        <span>{{ $item->alamat }}</span>
                                    </div>

                                    <div class="kos-metrics-row">
                                        <span class="metric-item">
                                            <i class="fa-solid fa-bed"></i>
                                            {{ $item->jumlah_kamar }} Kamar
                                        </span>

                                        @if ($item->tersedia)
                                            <span class="metric-item metric-avail">
                                                <i class="fa-regular fa-circle-check"></i>
                                                {{ $item->jumlah_kamar }} Tersedia
                                            </span>
                                        @else
                                            <span class="metric-item metric-unavail">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                Tidak tersedia
                                            </span>
                                        @endif

                                        <span class="metric-item metric-price">
                                            <i class="fa-regular fa-credit-card"></i>
                                            <strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong>
                                            <span>/ bulan</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="kos-actions-col">
                                <a href="{{ route('pemilik.kos.edit', $item) }}" class="btn-kelola-kamar">
                                    <i class="fa-solid fa-bed"></i> Kelola Kamar
                                </a>

                                <div class="kos-secondary-actions">
                                    <a href="{{ route('pemilik.kos.edit', $item) }}" class="btn-secondary-sm">
                                        Edit Data
                                    </a>

                                    <form action="{{ route('pemilik.kos.destroy', $item) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kos ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-secondary-sm btn-hapus-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state-card">
                            <p>Belum ada data kos yang sesuai dengan filter atau pencarian saat ini.</p>
                            <a href="{{ route('pemilik.kos.create') }}" class="btn-primary-add">
                                <i class="fa-solid fa-plus"></i> Tambah Kos Baru
                            </a>
                        </div>
                    @endforelse
                </div>

                <div class="kos-footer-bar">
                    @if (method_exists($kos, 'total') && $kos->total() > 0)
                        <span>
                            Menampilkan {{ $kos->firstItem() }}–{{ $kos->lastItem() }} dari {{ $kos->total() }}
                            properti kos
                        </span>
                        <div>
                            {{ $kos->links() }}
                        </div>
                    @else
                        <span>Menampilkan {{ $kos->count() }} properti kos</span>
                    @endif
                </div>
            </main>
        </div>
    </div>
</body>

</html>

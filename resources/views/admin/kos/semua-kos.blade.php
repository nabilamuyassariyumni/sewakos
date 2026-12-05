<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Data Kos - SewaKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS halaman pengelolaan kos -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/kelola-kos.css') }}">
</head>

<body class="admin-body">
    @php
        $daftarKos = $kosList ?? ($kos ?? collect());
        $statusAktif = $status ?? request('status', 'semua');
        $cariAktif = $keyword ?? request('cari', request('q', ''));
    @endphp

    <div class="admin-layout">
        <!-- Memanggil sidebar terpisah milik Admin -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar: pencarian global, tanggal, notifikasi, dan profil -->
            <header class="admin-topbar">
                <form action="{{ route('admin.kos.semua') }}" method="GET" class="admin-search-box">
                    @if ($statusAktif !== 'semua')
                        <input type="hidden" name="status" value="{{ $statusAktif }}">
                    @endif
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" value="{{ $cariAktif }}"
                        placeholder="Cari kos, transaksi, pemilik...">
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

            <main class="admin-content">
                <!-- Judul dan subjudul halaman -->
                <div class="kelola-header">
                    <h1>Pengelolaan Data Kos</h1>
                    <p>Kelola seluruh data kos yang ada di platform SewaKos.</p>
                </div>

                <!-- Filter status dan form pencarian -->
                <div class="kelola-toolbar">
                    <div class="kelola-filter-pills">
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'semua', 'page' => null]) }}"
                            class="kelola-pill {{ $statusAktif === 'semua' ? 'active' : '' }}">
                            Semua
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu', 'page' => null]) }}"
                            class="kelola-pill {{ $statusAktif === 'menunggu' ? 'active' : '' }}">
                            Menunggu
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui', 'page' => null]) }}"
                            class="kelola-pill {{ $statusAktif === 'disetujui' ? 'active' : '' }}">
                            Disetujui
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'ditolak', 'page' => null]) }}"
                            class="kelola-pill {{ $statusAktif === 'ditolak' ? 'active' : '' }}">
                            Ditolak
                        </a>
                    </div>

                    <form action="{{ route('admin.kos.semua') }}" method="GET" class="kelola-search-form">
                        @if ($statusAktif !== 'semua')
                            <input type="hidden" name="status" value="{{ $statusAktif }}">
                        @endif
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="cari" value="{{ $cariAktif }}"
                            placeholder="Cari nama kos atau pemilik...">
                    </form>
                </div>

                <!-- Tabel seluruh data kos -->
                <section class="kelola-table-card">
                    <div class="table-responsive">
                        <table class="kelola-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kos</th>
                                    <th>Pemilik</th>
                                    <th>Kategori</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarKos as $index => $item)
                                    @php
                                        $nomor = method_exists($daftarKos, 'firstItem')
                                            ? $daftarKos->firstItem() + $index
                                            : $index + 1;
                                        $katLower = strtolower($item->kategori ?? '');
                                        $katClass = str_contains($katLower, 'putri')
                                            ? 'is-putri'
                                            : (str_contains($katLower, 'putra')
                                                ? 'is-putra'
                                                : (str_contains($katLower, 'campur')
                                                    ? 'is-campur'
                                                    : 'is-default'));
                                        $stVerif = $item->status_verifikasi ?? 'menunggu';
                                    @endphp
                                    <tr>
                                        <td class="kelola-no">{{ $nomor }}</td>
                                        <td class="kelola-kos-name">{{ $item->nama_kos }}</td>
                                        <td class="kelola-pemilik">{{ $item->pemilik->name ?? '-' }}</td>
                                        <td>
                                            <span class="kat-chip {{ $katClass }}">{{ $item->kategori }}</span>
                                        </td>
                                        <td class="kelola-alamat">{{ $item->alamat }}</td>
                                        <td>
                                            @if ($stVerif === 'disetujui')
                                                <span class="st-chip is-approved">Disetujui</span>
                                            @elseif ($stVerif === 'ditolak')
                                                <span class="st-chip is-rejected">Ditolak</span>
                                            @else
                                                <span class="st-chip is-pending">Menunggu</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.kos.detail', $item->id) }}" class="btn-kelola-aksi">
                                                Periksa
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="kelola-empty">
                                            Belum ada data kos yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if (method_exists($daftarKos, 'links'))
                        <div class="kelola-pagination">
                            {{ $daftarKos->links() }}
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>

</html>

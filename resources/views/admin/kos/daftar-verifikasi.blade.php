<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Verifikasi Kos - SewaKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS khusus daftar verifikasi kos -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/verifikasi.css') }}">
</head>

<body class="admin-body">
    @php
        $daftarKos = $kosList ?? ($kos ?? collect());
        $statusFilter = $status ?? request('status', 'menunggu');
        $kategoriFilter = request('kategori', 'semua');
        $cariFilter = request('cari', '');
    @endphp

    <div class="admin-layout">
        <!-- Memanggil sidebar terpisah milik Admin -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar: pencarian cepat, tanggal, notifikasi, dan profil -->
            <header class="admin-topbar">
                <form action="{{ route('admin.kos.index') }}" method="GET" class="admin-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="cari" value="{{ $cariFilter }}"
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
                <!-- Judul dan deskripsi halaman -->
                <div class="verif-header">
                    <h1>Daftar Verifikasi Kos</h1>
                    <p>Periksa pengajuan data kos dari pemilik sebelum ditampilkan kepada pencari kos di platform
                        SewaKos.</p>
                </div>

                <!-- Form pencarian dan filter kategori/status -->
                <form action="{{ route('admin.kos.index') }}" method="GET" class="verif-toolbar" id="verifFilterForm">
                    <div class="verif-search-input">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" name="cari" value="{{ $cariFilter }}"
                            placeholder="Cari nama kos, pemilik, atau lokasi...">
                    </div>

                    <div class="verif-filter-group">
                        <label class="verif-select-box">
                            <span>KATEGORI:</span>
                            <select name="kategori" onchange="this.form.submit()">
                                <option value="semua" {{ $kategoriFilter === 'semua' ? 'selected' : '' }}>Semua
                                </option>
                                <option value="Putra" {{ $kategoriFilter === 'Putra' ? 'selected' : '' }}>Putra
                                </option>
                                <option value="Putri" {{ $kategoriFilter === 'Putri' ? 'selected' : '' }}>Putri
                                </option>
                                <option value="Campur" {{ $kategoriFilter === 'Campur' ? 'selected' : '' }}>Campur
                                </option>
                                <option value="Pasutri/Keluarga"
                                    {{ $kategoriFilter === 'Pasutri/Keluarga' ? 'selected' : '' }}>Pasutri/Keluarga
                                </option>
                            </select>
                        </label>

                        <label class="verif-select-box">
                            <span>STATUS:</span>
                            <select name="status" onchange="this.form.submit()">
                                <option value="menunggu" {{ $statusFilter === 'menunggu' ? 'selected' : '' }}>Menunggu
                                    Verifikasi</option>
                                <option value="disetujui" {{ $statusFilter === 'disetujui' ? 'selected' : '' }}>
                                    Disetujui</option>
                                <option value="ditolak" {{ $statusFilter === 'ditolak' ? 'selected' : '' }}>Ditolak
                                </option>
                                <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua</option>
                            </select>
                        </label>

                        <a href="{{ route('admin.kos.index') }}" class="btn-reset-filter" title="Reset Filter">
                            <i class="fa-solid fa-filter-circle-xmark"></i>
                        </a>
                    </div>
                </form>

                <!-- Tabel daftar pengajuan verifikasi kos -->
                <section class="verif-table-card">
                    <div class="table-responsive">
                        <table class="verif-table">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NAMA KOS</th>
                                    <th>PEMILIK</th>
                                    <th>KATEGORI</th>
                                    <th>ALAMAT</th>
                                    <th>STATUS</th>
                                    <th>AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarKos as $index => $item)
                                    @php
                                        $nomorUrut = method_exists($daftarKos, 'firstItem')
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
                                        <td class="verif-no">{{ $nomorUrut }}</td>
                                        <td class="verif-kos-name">{{ $item->nama_kos }}</td>
                                        <td class="verif-pemilik-name">{{ $item->pemilik->name ?? '-' }}</td>
                                        <td>
                                            <span class="kat-badge {{ $katClass }}">{{ $item->kategori }}</span>
                                        </td>
                                        <td class="verif-alamat">
                                            {{ \Illuminate\Support\Str::limit($item->alamat, 48) }}</td>
                                        <td>
                                            @if ($stVerif === 'disetujui')
                                                <span class="st-badge is-approved">
                                                    <i class="fa-solid fa-circle"></i> Disetujui
                                                </span>
                                            @elseif ($stVerif === 'ditolak')
                                                <span class="st-badge is-rejected">
                                                    <i class="fa-solid fa-circle"></i> Ditolak
                                                </span>
                                            @else
                                                <span class="st-badge is-pending">
                                                    <i class="fa-solid fa-circle"></i> Menunggu Verifikasi
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($stVerif === 'menunggu')
                                                <a href="{{ route('admin.kos.show', $item->id) }}" class="btn-periksa">
                                                    <i class="fa-regular fa-eye"></i> Periksa
                                                </a>
                                            @else
                                                <a href="{{ route('admin.kos.show', $item->id) }}"
                                                    class="btn-detail-outline">
                                                    <i class="fa-solid fa-circle-info"></i> Detail
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="verif-empty">
                                            Belum ada data kos yang sesuai dengan filter verifikasi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Informasi jumlah data dan pagination -->
                    <div class="verif-footer">
                        @if (method_exists($daftarKos, 'total') && $daftarKos->total() > 0)
                            <span>
                                Menampilkan {{ $daftarKos->firstItem() }}–{{ $daftarKos->lastItem() }} dari
                                {{ $daftarKos->total() }} data verifikasi kos
                            </span>
                            <div class="verif-pagination">
                                {{ $daftarKos->links() }}
                            </div>
                        @else
                            <span>Menampilkan {{ $daftarKos->count() }} data verifikasi kos</span>
                        @endif
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>

</html>

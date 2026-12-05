<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - SewaKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS halaman riwayat transaksi -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/transaksi.css') }}">
</head>

<body class="admin-body">
    @php
        $daftarTransaksi = $transaksiList ?? ($transaksi ?? collect());
        $statusAktif = $status ?? request('status', 'semua');
        $cariAktif = $cari ?? request('cari', request('q', ''));
    @endphp

    <div class="admin-layout">
        <!-- Memanggil sidebar terpisah milik Admin -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar: pencarian global, tanggal, notifikasi, dan profil -->
            <header class="admin-topbar">
                <form action="{{ route('admin.transaksi.index') }}" method="GET" class="admin-search-box">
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
                <!-- Judul dan deskripsi halaman -->
                <div class="trx-header">
                    <h1>Riwayat Transaksi</h1>
                    <p>Pantau seluruh transaksi pembayaran di platform SewaKos.</p>
                </div>

                <!-- 3 Kartu ringkasan statistik transaksi -->
                <section class="trx-stats-grid">
                    <div class="trx-stat-card">
                        <div class="trx-stat-label">Total Transaksi</div>
                        <div class="trx-stat-value">{{ $totalTransaksi ?? 0 }}</div>
                    </div>

                    <div class="trx-stat-card">
                        <div class="trx-stat-label">Transaksi Berhasil</div>
                        <div class="trx-stat-value is-success">{{ $transaksiBerhasil ?? 0 }}</div>
                    </div>

                    <div class="trx-stat-card">
                        <div class="trx-stat-label">Total Pendapatan</div>
                        <div class="trx-stat-value">Rp {{ number_format($totalPendapatan ?? 0, 0, ',', '.') }}</div>
                    </div>
                </section>

                <!-- Filter tab status dan form pencarian -->
                <section class="trx-filter-card">
                    <div class="trx-tabs">
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'semua', 'page' => null]) }}"
                            class="trx-tab-btn {{ $statusAktif === 'semua' ? 'active' : '' }}">
                            Semua
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'lunas', 'page' => null]) }}"
                            class="trx-tab-btn {{ in_array($statusAktif, ['lunas', 'berhasil'], true) ? 'active' : '' }}">
                            Lunas
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'menunggu', 'page' => null]) }}"
                            class="trx-tab-btn {{ $statusAktif === 'menunggu' ? 'active' : '' }}">
                            Menunggu
                        </a>
                        <a href="{{ request()->fullUrlWithQuery(['status' => 'gagal', 'page' => null]) }}"
                            class="trx-tab-btn {{ $statusAktif === 'gagal' ? 'active' : '' }}">
                            Gagal
                        </a>
                    </div>

                    <form action="{{ route('admin.transaksi.index') }}" method="GET" class="trx-search-form">
                        @if ($statusAktif !== 'semua')
                            <input type="hidden" name="status" value="{{ $statusAktif }}">
                        @endif
                        <div class="trx-search-input-wrap">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="text" name="cari" value="{{ $cariAktif }}"
                                placeholder="Cari Order ID / Pencari / Kos...">
                        </div>
                        <button type="submit" class="btn-trx-cari">Cari</button>
                    </form>
                </section>

                <!-- Tabel daftar riwayat transaksi -->
                <section class="trx-table-card">
                    <div class="table-responsive">
                        <table class="trx-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Order ID</th>
                                    <th>Kos</th>
                                    <th>Pencari</th>
                                    <th>Pemilik</th>
                                    <th>Nominal</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarTransaksi as $index => $trx)
                                    @php
                                        $nomor = method_exists($daftarTransaksi, 'firstItem')
                                            ? $daftarTransaksi->firstItem() + $index
                                            : $index + 1;
                                        $stBayar = strtolower($trx->status_pembayaran ?? '');
                                        $orderCode = $trx->order_id ?: 'BOOKING-' . $trx->id;
                                        $tanggalTrx = $trx->dibayar_pada ?? $trx->created_at;
                                    @endphp
                                    <tr>
                                        <td>{{ $nomor }}</td>
                                        <td class="trx-order-id">{{ $orderCode }}</td>
                                        <td>{{ $trx->kos->nama_kos ?? '-' }}</td>
                                        <td>{{ $trx->pencari->name ?? '-' }}</td>
                                        <td>{{ $trx->kos->pemilik->name ?? '-' }}</td>
                                        <td class="trx-nominal">Rp
                                            {{ number_format($trx->total_harga ?? 0, 0, ',', '.') }}</td>
                                        <td>{{ $tanggalTrx ? \Carbon\Carbon::parse($tanggalTrx)->locale('id')->translatedFormat('d M Y') : '-' }}
                                        </td>
                                        <td>
                                            @if (in_array($stBayar, ['berhasil', 'lunas', 'settlement', 'capture'], true))
                                                <span class="trx-status-badge is-success">BERHASIL</span>
                                            @elseif (in_array($stBayar, ['menunggu_pembayaran', 'menunggu', 'pending'], true))
                                                <span class="trx-status-badge is-pending">MENUNGGU PEMBAYARAN</span>
                                            @elseif (in_array($stBayar, ['gagal', 'kedaluwarsa', 'expire', 'deny', 'cancel'], true))
                                                <span
                                                    class="trx-status-badge is-failed">{{ strtoupper(str_replace('_', ' ', $stBayar)) }}</span>
                                            @else
                                                <span
                                                    class="trx-status-badge is-neutral">{{ strtoupper($stBayar ?: 'BELUM ADA') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (!empty($trx->kos_id))
                                                <a href="{{ route('admin.kos.show', $trx->kos_id) }}"
                                                    class="trx-aksi-link">
                                                    Lihat Kos
                                                </a>
                                            @else
                                                <span>-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="trx-empty">
                                            Belum ada data transaksi yang sesuai dengan filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if (method_exists($daftarTransaksi, 'links'))
                        <div class="trx-pagination">
                            {{ $daftarTransaksi->links() }}
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>

</html>

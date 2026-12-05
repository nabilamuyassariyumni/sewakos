<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SewaKos</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Panggil CSS sidebar terpisah dan CSS utama dashboard admin -->
    <link rel="stylesheet" href="{{ asset('css/admin/sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard-admin.css') }}">
</head>

<body class="admin-body">
    <div class="admin-layout">
        <!-- Memanggil komponen sidebar terpisah -->
        @include('admin.components.sidebar')

        <div class="admin-main-wrap">
            <!-- Topbar: pencarian global, tanggal, notifikasi, dan profil -->
            <header class="admin-topbar">
                <form action="{{ route('admin.kos.semua') }}" method="GET" class="admin-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" value="{{ request('q') }}"
                        placeholder="Cari kos, transaksi, pemilik...">
                </form>

                <div class="admin-topbar-right">
                    <span class="admin-date-text">
                        <i class="fa-regular fa-calendar"></i>
                        {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}
                    </span>

                    <a href="{{ route('admin.notifikasi.index') }}" class="admin-icon-btn" title="Notifikasi">
                        <i class="fa-regular fa-bell"></i>
                        @if (($jumlahNotifikasiBelumDibaca ?? 0) > 0)
                            <span class="admin-bell-dot"></span>
                        @endif
                    </a>

                    <a href="{{ route('profile.edit') }}" class="admin-icon-btn" title="Profil Admin">
                        <i class="fa-regular fa-user"></i>
                    </a>
                </div>
            </header>

            <main class="admin-content">
                <!-- Header sambutan admin dan tombol cepat ke antrean verifikasi -->
                <section class="admin-hero-header">
                    <h1>Selamat Datang Kembali, {{ Auth::user()->name ?? 'Admin Utama' }}!</h1>
                    <p>Kelola performa properti kos, verifikasi mitra pemilik baru, dan pantau booking secara real-time
                        dari satu kendali higienis &amp; terpadu.</p>
                    <div class="admin-hero-actions">
                        <a href="{{ route('admin.kos.index') }}" class="btn-antrean">
                            <i class="fa-regular fa-file-lines"></i>
                            <span>Lihat Antrean ({{ $kosMenunggu ?? 0 }})</span>
                        </a>
                    </div>
                </section>

                <!-- 4 Kartu KPI Utama -->
                <section class="admin-kpi-grid">
                    <div class="admin-kpi-card">
                        <div class="kpi-head">
                            <span>Total Pengguna Aktif</span>
                            <span class="kpi-icon-square"><i class="fa-solid fa-user-plus"></i></span>
                        </div>
                        <div class="kpi-number">{{ number_format($totalPengguna ?? 0, 0, ',', '.') }}</div>
                        <div class="kpi-foot">
                            <span class="trend-positive"><i class="fa-solid fa-arrow-trend-up"></i> Terdaftar</span>
                            <span class="kpi-muted">di platform</span>
                        </div>
                    </div>

                    <div class="admin-kpi-card">
                        <div class="kpi-head">
                            <span>Kos Terverifikasi</span>
                            <span class="kpi-icon-square"><i class="fa-solid fa-house"></i></span>
                        </div>
                        <div class="kpi-number">
                            {{ number_format($kosDisetujui ?? 0, 0, ',', '.') }} <small>Properti</small>
                        </div>
                        <div class="kpi-foot">
                            <span class="trend-positive">+{{ $totalKos ?? 0 }}</span>
                            <span class="kpi-muted">total kos</span>
                        </div>
                    </div>

                    <div class="admin-kpi-card">
                        <div class="kpi-head">
                            <span>Menunggu Verifikasi</span>
                            <span class="kpi-icon-square"><i class="fa-solid fa-hourglass-half"></i></span>
                        </div>
                        <div class="kpi-number">
                            {{ number_format($kosMenunggu ?? 0, 0, ',', '.') }} <small>Berkas</small>
                        </div>
                        <div class="kpi-foot">
                            <span class="trend-warning"><i class="fa-solid fa-circle-exclamation"></i> Perlu
                                Tindakan</span>
                            <span class="kpi-muted">antrean aktif</span>
                        </div>
                    </div>

                    <div class="admin-kpi-card">
                        <div class="kpi-head">
                            <span>Booking Berjalan</span>
                            <span class="kpi-icon-square"><i class="fa-regular fa-clipboard"></i></span>
                        </div>
                        <div class="kpi-number">
                            {{ number_format($totalBooking ?? 0, 0, ',', '.') }} <small>Sewa</small>
                        </div>
                        <div class="kpi-foot">
                            <span class="trend-positive"><i class="fa-regular fa-circle-check"></i> Aktif</span>
                            <span class="kpi-muted">transaksi sewa</span>
                        </div>
                    </div>
                </section>

                <!-- Baris Grafik: Tren Transaksi (Kiri) & Distribusi Tipe Properti (Kanan) -->
                <section class="admin-charts-grid">
                    <div class="admin-panel-card">
                        <div class="panel-top-row">
                            <div>
                                <h2>Tren Transaksi &amp; Okupansi Kamar</h2>
                                <p>Analisis booking dan tingkat pengajuan sewa per bulan</p>
                            </div>
                            <div class="range-pills">
                                <a href="{{ request()->fullUrlWithQuery(['rentang' => '6m']) }}"
                                    class="range-pill {{ ($rentang ?? '6m') === '6m' ? 'active' : '' }}">6 Bulan</a>
                                <a href="{{ request()->fullUrlWithQuery(['rentang' => '12m']) }}"
                                    class="range-pill {{ ($rentang ?? '6m') === '12m' ? 'active' : '' }}">1 Tahun</a>
                                <a href="{{ request()->fullUrlWithQuery(['rentang' => 'all']) }}"
                                    class="range-pill {{ ($rentang ?? '6m') === 'all' ? 'active' : '' }}">Semua</a>
                            </div>
                        </div>

                        <!-- Canvas untuk Chart.js garis tren -->
                        <div class="chart-canvas-wrap">
                            <canvas id="trenChart" height="175"></canvas>
                        </div>

                        <div class="chart-bottom-summary">
                            <div class="summary-dot-item">
                                <span class="dot-blue"></span>
                                <div>
                                    <strong>Booking Masuk</strong>
                                    <small>{{ $totalBooking ?? 0 }} Reservasi</small>
                                </div>
                            </div>
                            <div class="summary-dot-item">
                                <span class="dot-green"></span>
                                <div>
                                    <strong>Kos Terverifikasi</strong>
                                    <small>{{ $kosDisetujui ?? 0 }} Properti Aktif</small>
                                </div>
                            </div>
                            <a href="{{ route('admin.transaksi.index') }}" class="panel-link-blue">
                                Lihat Laporan Lengkap <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <div class="admin-panel-card">
                        <div class="panel-top-row">
                            <div>
                                <h2>Distribusi Tipe Properti</h2>
                                <p>Berdasarkan kategori sewa kos di platform</p>
                            </div>
                            <span class="panel-corner-icon"><i class="fa-solid fa-circle-info"></i></span>
                        </div>

                        <!-- Canvas donut chart + angka total di tengah -->
                        <div class="donut-center-wrap">
                            <canvas id="donutChart" width="140" height="140"></canvas>
                            <div class="donut-center-label">
                                <strong>{{ $kosDisetujui ?? ($totalKos ?? 0) }}</strong>
                                <span>TOTAL KOS</span>
                            </div>
                        </div>

                        <!-- Legenda kategori beserta jumlah dan persentase -->
                        <div class="donut-legend-list">
                            @php $legendColors = ['#0052CC', '#4C9AFF', '#00B8D9', '#6554C0']; @endphp
                            @foreach ($distribusiProperti ?? [] as $idx => $row)
                                <div class="donut-legend-row">
                                    <span class="legend-left">
                                        <span class="legend-swatch"
                                            style="background-color: {{ $legendColors[$idx % count($legendColors)] }};"></span>
                                        <span>{{ $row['label'] }}</span>
                                    </span>
                                    <span class="legend-right">
                                        <small>{{ $row['jumlah'] }} Kos</small>
                                        <strong>{{ $row['persen'] }}%</strong>
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>

                <!-- Baris Bawah: Pengajuan Kos Terbaru (Kiri) & Booking Terakhir (Kanan) -->
                <section class="admin-bottom-grid">
                    <div class="admin-panel-card">
                        <div class="panel-top-row">
                            <div>
                                <h2>Pengajuan Kos Terbaru</h2>
                                <p>Mitra pemilik baru yang mengajukan inspeksi verifikasi</p>
                            </div>
                            <a href="{{ route('admin.kos.index') }}" class="panel-link-blue">
                                Lihat Semua ({{ $kosMenunggu ?? 0 }}) &rsaquo;
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="admin-compact-table">
                                <thead>
                                    <tr>
                                        <th>NAMA KOS &amp; LOKASI</th>
                                        <th>PEMILIK</th>
                                        <th>STATUS</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($pengajuanTerbaru as $item)
                                        @php
                                            $namaPemilik = $item->pemilik->name ?? 'Pemilik';
                                            $inisialPemilik = collect(explode(' ', trim($namaPemilik)))
                                                ->filter()
                                                ->take(2)
                                                ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                                ->implode('');
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="cell-primary">{{ $item->nama_kos }}</div>
                                                <div class="cell-sub"><i class="fa-solid fa-location-dot"></i>
                                                    {{ \Illuminate\Support\Str::limit($item->alamat, 34) }}</div>
                                            </td>
                                            <td>
                                                <div class="mini-user-cell">
                                                    <span class="mini-avatar">{{ $inisialPemilik ?: 'PM' }}</span>
                                                    <div>
                                                        <div class="cell-primary">{{ $namaPemilik }}</div>
                                                        <div class="cell-sub">{{ $item->pemilik->email ?? '-' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($item->status_verifikasi === 'disetujui')
                                                    <span class="badge-pill is-success">Aktif</span>
                                                @elseif ($item->status_verifikasi === 'ditolak')
                                                    <span class="badge-pill is-danger">Ditolak</span>
                                                @else
                                                    <span class="badge-pill is-warning">Menunggu</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.kos.show', $item->id) }}"
                                                    class="btn-aksi-pill {{ $item->status_verifikasi === 'menunggu' ? 'is-primary' : 'is-soft' }}">
                                                    {{ $item->status_verifikasi === 'menunggu' ? 'Periksa' : 'Detail' }}
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="empty-cell">Belum ada data pengajuan kos.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="admin-panel-card">
                        <div class="panel-top-row">
                            <div>
                                <h2>Booking &amp; Reservasi Terakhir</h2>
                                <p>Aktivitas sewa masuk terbaru dari calon penghuni</p>
                            </div>
                            <a href="{{ route('admin.transaksi.index') }}" class="panel-link-blue">
                                Lihat Semua Booking &rsaquo;
                            </a>
                        </div>

                        <div class="table-responsive">
                            <table class="admin-compact-table">
                                <thead>
                                    <tr>
                                        <th>ID &amp; PENYEWA</th>
                                        <th>PROPERTI KOS</th>
                                        <th>BIAYA SEWA</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse (($bookingTerakhir ?? collect()) as $trx)
                                        @php
                                            $namaPencari = $trx->pencari->name ?? 'Penyewa';
                                            $inisialPencari = collect(explode(' ', trim($namaPencari)))
                                                ->filter()
                                                ->take(2)
                                                ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                                ->implode('');
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="mini-user-cell">
                                                    <span class="mini-avatar">{{ $inisialPencari ?: 'PN' }}</span>
                                                    <div>
                                                        <div class="cell-primary">{{ $namaPencari }}</div>
                                                        <div class="cell-sub">
                                                            BK-{{ str_pad($trx->id, 4, '0', STR_PAD_LEFT) }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="cell-primary">{{ $trx->kos->nama_kos ?? 'Kos' }}</div>
                                                <div class="cell-sub">{{ $trx->durasi_bulan }} Bln &bull; Masuk
                                                    {{ \Carbon\Carbon::parse($trx->tanggal_mulai)->format('d M') }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="cell-primary">Rp
                                                    {{ number_format($trx->total_harga, 0, ',', '.') }}</div>
                                            </td>
                                            <td>
                                                @if ($trx->status === 'disetujui')
                                                    <span class="badge-pill is-success">Dikonfirmasi</span>
                                                @elseif ($trx->status === 'menunggu')
                                                    <span class="badge-pill is-warning">Menunggu Bayar</span>
                                                @else
                                                    <span
                                                        class="badge-pill is-neutral">{{ ucfirst($trx->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="empty-cell">Belum ada data booking terbaru.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>

    @php
        $chartLabels = $trenLabels ?? ['Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt'];
        $chartValues = $trenValues ?? [0, 0, 0, 0, 0, 0];
        $chartDistribusi = $distribusiProperti ?? [];
    @endphp

    <!-- Script Chart.js untuk menggambar grafik tren dan distribusi tipe properti -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (function() {
            const trenCtx = document.getElementById('trenChart');
            if (trenCtx && window.Chart) {
                new Chart(trenCtx, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode($chartLabels) !!},
                        datasets: [{
                            label: 'Booking',
                            data: {!! json_encode($chartValues) !!},
                            borderColor: '#0052CC',
                            backgroundColor: 'rgba(0, 82, 204, 0.08)',
                            borderWidth: 2.5,
                            pointRadius: 4,
                            pointBackgroundColor: '#FFFFFF',
                            pointBorderColor: '#0052CC',
                            pointBorderWidth: 2,
                            tension: 0.25,
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#6B7280',
                                    font: {
                                        size: 11
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    color: '#6B7280',
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            }

            const donutCtx = document.getElementById('donutChart');
            if (donutCtx && window.Chart) {
                const distribusi = {!! json_encode($chartDistribusi) !!};
                new Chart(donutCtx, {
                    type: 'doughnut',
                    data: {
                        labels: distribusi.map(d => d.label),
                        datasets: [{
                            data: distribusi.map(d => d.jumlah),
                            backgroundColor: ['#0052CC', '#4C9AFF', '#00B8D9', '#6554C0'],
                            borderWidth: 0,
                            cutout: '74%'
                        }]
                    },
                    options: {
                        responsive: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        })();
    </script>
</body>

</html>

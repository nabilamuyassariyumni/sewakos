<!-- Komponen sidebar kiri Admin (dapat dipanggil ulang di halaman admin lainnya) -->
<aside class="admin-sidebar" id="adminSidebar">
    <!-- Bagian logo/brand platform -->
    <div class="admin-sidebar-brand">
        <span class="admin-brand-icon"><i class="fa-solid fa-building-columns"></i></span>
        <span class="admin-brand-text">KosAdmin</span>
        <span class="admin-brand-dot"></span>
    </div>

    <!-- Daftar menu navigasi utama Admin -->
    <nav class="admin-sidebar-nav">
        <a href="{{ route('dashboard.admin') }}"
            class="admin-nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
            <i class="fa-solid fa-table-cells-large"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.kos.index') }}"
            class="admin-nav-link {{ request()->routeIs('admin.kos.index', 'admin.kos.show') ? 'active' : '' }}">
            <i class="fa-regular fa-circle-check"></i>
            <span>Verifikasi Kos</span>
            @if (($kosMenunggu ?? 0) > 0)
                <span class="admin-nav-badge">{{ $kosMenunggu }}</span>
            @endif
        </a>

        <a href="{{ route('admin.kos.semua') }}"
            class="admin-nav-link {{ request()->routeIs('admin.kos.semua') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Kelola Kos</span>
        </a>

        <a href="{{ route('admin.transaksi.index') }}"
            class="admin-nav-link {{ request()->routeIs('admin.transaksi.index') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i>
            <span>Riwayat Transaksi</span>
        </a>

        <a href="{{ route('admin.user.index') }}"
            class="admin-nav-link {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-simple"></i>
            <span>Manajemen Pengguna</span>
        </a>

        <a href="{{ route('profile.edit') }}"
            class="admin-nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="fa-solid fa-gear"></i>
            <span>Pengaturan</span>
        </a>
    </nav>

    <!-- Bagian bawah sidebar: informasi akun admin aktif & tombol logout -->
    <div class="admin-sidebar-footer">
        <div class="admin-profile-mini">
            <div class="admin-profile-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
            </div>
            <div class="admin-profile-meta">
                <div class="admin-profile-name">{{ Auth::user()->name ?? 'Admin Utama' }}</div>
                <div class="admin-profile-email">{{ Auth::user()->email ?? '' }}</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="admin-logout-form">
            @csrf
            <button type="submit" class="admin-logout-btn" title="Keluar">
                <i class="fa-solid fa-ellipsis-vertical"></i>
            </button>
        </form>
    </div>
</aside>


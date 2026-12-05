<!-- Komponen sidebar kiri Pemilik Kos (dapat dipanggil ulang di halaman pemilik lainnya) -->
<aside class="pemilik-sidebar" id="pemilikSidebar">
    <!-- Logo / brand aplikasi -->
    <div class="pemilik-sidebar-brand">
        <span class="pemilik-brand-icon"><i class="fa-solid fa-house-chimney"></i></span>
        <span class="pemilik-brand-text">SewaKos</span>
        <span class="pemilik-brand-dot"></span>
    </div>

    <!-- Menu navigasi utama Pemilik -->
    <nav class="pemilik-sidebar-nav">
        <a href="{{ url('/dashboard/pemilik') }}"
            class="pemilik-nav-link {{ request()->is('dashboard/pemilik*') ? 'active' : '' }}">
            <i class="fa-solid fa-table-cells-large"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/pemilik/kos') }}"
            class="pemilik-nav-link {{ request()->is('pemilik/kos*') ? 'active' : '' }}">
            <i class="fa-solid fa-building"></i>
            <span>Kelola Kos</span>
        </a>

        <a href="{{ url('/pemilik/booking') }}"
            class="pemilik-nav-link {{ request()->is('pemilik/booking*', 'pemilik/transaksi*') ? 'active' : '' }}">
            <i class="fa-solid fa-receipt"></i>
            <span>Booking &amp; Sewa</span>
        </a>

        <a href="{{ route('profile.edit') }}"
            class="pemilik-nav-link {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
            <i class="fa-regular fa-user"></i>
            <span>Profil Saya</span>
        </a>
    </nav>

    <!-- Bagian bawah sidebar: informasi akun pemilik & tombol logout -->
    <div class="pemilik-sidebar-footer">
        <div class="pemilik-profile-mini">
            <div class="pemilik-profile-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 2)) }}
            </div>
            <div class="pemilik-profile-meta">
                <div class="pemilik-profile-name">{{ Auth::user()->name ?? 'Pemilik Kos' }}</div>
                <div class="pemilik-profile-email">{{ Auth::user()->email ?? '' }}</div>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="pemilik-logout-form">
            @csrf
            <button type="submit" class="pemilik-logout-btn" title="Keluar">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>
    </div>
</aside>

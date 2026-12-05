{{-- Navbar Khusus Pencari --}}
<link rel="stylesheet" href="{{ asset('css/pencari/navbar.css') }}">

<nav class="sewa-navbar">
    <a href="{{ route('dashboard.pencari') }}" class="sewa-logo">
        <i class="fa-solid fa-house-chimney"></i>
        SewaKos
    </a>

    <div class="sewa-nav-menu">
        <a href="{{ route('dashboard.pencari') }}" class="active"><i class="fa-solid fa-house"></i> Beranda</a>
        <a href="{{ route('pencari.favorit.index') }}"><i class="fa-regular fa-heart"></i> Favorit</a>
        <a href="#"><i class="fa-regular fa-bell"></i> Notifikasi</a>
        <a href="{{ route('pencari.booking.index') }}"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat
            Booking</a>
    </div>

    <div class="sewa-profile">
        <div class="profile-icon">
            <i class="fa-solid fa-user"></i>
        </div>
        <span>{{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button" title="Keluar">
                <i class="fa-solid fa-right-from-bracket"></i>
            </button>
        </form>
    </div>
</nav>

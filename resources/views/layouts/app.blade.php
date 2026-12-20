<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'UNIMUSMART')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>

<body>

    {{-- Menentukan mode pengguna --}}
    @php
    $activeRole = null;

    if (auth()->check()) {
    $activeRole = session('active_role');

    if (!in_array($activeRole, ['pembeli', 'penjual'], true)) {
    $activeRole = auth()->user()->role;

    if (!in_array($activeRole, ['pembeli', 'penjual'], true)) {
    $activeRole = 'pembeli';
    }
    }
    }
    @endphp

    <header class="site-header">
        <div class="container">

            <a href="{{ url('/index') }}" class="logo">
                UNIMUSMART
            </a>

            <nav class="navbar">
                <a href="{{ url('/index') }}"
                    class="{{ request()->is('index') ? 'active' : '' }}">
                    Beranda
                </a>

                <a href="{{ route('barang.katalog') }}"
                    class="{{ request()->is('katalog*') ? 'active' : '' }}">
                    Katalog
                </a>

                @auth
                @if($activeRole === 'pembeli')
                <a href="{{ route('pembeli.dashboard') }}"
                    class="{{ request()->is('dashboard-pembeli') ? 'active' : '' }}">
                    Dashboard Pembeli
                </a>

                @elseif($activeRole === 'penjual')
                <a href="{{ route('penjual.dashboard') }}"
                    class="{{ request()->is('dashboard-penjual') ? 'active' : '' }}">
                    Dashboard Penjual
                </a>

                <a href="{{ route('barang.create') }}"
                    class="{{ request()->is('jual') ? 'active' : '' }}">
                    Jual Barang
                </a>
                @endif

                <a href="{{ route('chat.index') }}"
                    class="{{ request()->is('chat*') ? 'active' : '' }}">
                    Chat
                </a>

                <a href="{{ route('profil') }}"
                    class="{{ request()->is('profil') ? 'active' : '' }}">
                    Profil Saya
                </a>

                @endauth

                <a href="{{ route('transaksi') }}"
                    class="{{ request()->is('transaksi*') ? 'active' : '' }}">
                    Transaksi
                </a>

                <a href="{{ route('bantuan') }}"
                    class="{{ request()->is('bantuan') ? 'active' : '' }}">
                    Bantuan
                </a>
            </nav>

            <div class="header-auth">
                @guest
                <a href="{{ route('login') }}" class="header-login">
                    Masuk
                </a>

                <a href="{{ route('register') }}" class="header-register">
                    Daftar
                </a>
                @else

                {{-- Tombol ganti mode pengguna --}}
                <form action="{{ route('role.switch') }}" method="POST" style="display: inline;">
                    @csrf

                    <input type="hidden" name="role" value="{{ $activeRole === 'penjual' ? 'pembeli' : 'penjual' }}">
                    <button type="submit" class="header-switch">
                        Beralih ke {{ $activeRole === 'penjual' ? 'Pembeli' : 'Penjual' }}
                    </button>
                </form>

                {{-- Logout --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="header-logout">
                        Keluar
                    </button>
                </form>
                @endguest
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} UNIMUSMART</p>

            <p>
                Marketplace preloved mahasiswa Universitas Muhammadiyah Semarang.
            </p>
        </div>
    </footer>

</body>

</html>
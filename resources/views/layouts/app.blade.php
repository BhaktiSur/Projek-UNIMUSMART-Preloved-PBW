<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Preloved UNIMUS')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <script src="{{ asset('js/app.js') }}" defer></script>
</head>

<body>

    <header class="site-header">
        <div class="container">

            <a href="{{ url('/index') }}" class="logo">
                Preloved UNIMUS
            </a>

            <nav class="navbar">

                <a href="{{ url('/index') }}"
                    class="{{ request()->is('index') ? 'active' : '' }}">
                    Beranda
                </a>

                <a href="{{ url('/katalog') }}"
                    class="{{ request()->is('katalog*') ? 'active' : '' }}">
                    Katalog
                </a>

                @auth
                    @if(auth()->user()->role === 'penjual')

                        <a href="{{ route('penjual.dashboard') }}"
                            class="{{ request()->is('dashboard-penjual') ? 'active' : '' }}">
                            Dashboard Penjual
                        </a>

                        <a href="{{ route('barang.create') }}"
                            class="{{ request()->is('jual') ? 'active' : '' }}">
                            Jual Barang
                        </a>

                    @endif
                @endauth

                <a href="{{ url('/transaksi') }}"
                    class="{{ request()->is('transaksi*') ? 'active' : '' }}">
                    Transaksi
                </a>

                <a href="{{ url('/bantuan') }}"
                    class="{{ request()->is('bantuan') ? 'active' : '' }}">
                    Bantuan
                </a>

                @auth

                    <a href="{{ url('/profil') }}"
                        class="{{ request()->is('profil') ? 'active' : '' }}">
                        Profil Saya
                    </a>

                    <a href="{{ route('chat.index') }}"
                        class="{{ request()->is('chat*') ? 'active' : '' }}">
                        Chat
                    </a>

                @endauth

            </nav>

            @guest

                <a href="{{ route('login') }}">
                    Masuk
                </a>

            @else

                <form action="{{ route('logout') }}" method="POST"
                    style="display: inline;">
                    @csrf

                    <button type="submit">
                        Keluar
                    </button>
                </form>

            @endguest

        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">

            <p>&copy; {{ date('Y') }} Preloved UNIMUS</p>
            <p>Marketplace preloved mahasiswa UNIMUS.</p>

        </div>
    </footer>

</body>

</html>

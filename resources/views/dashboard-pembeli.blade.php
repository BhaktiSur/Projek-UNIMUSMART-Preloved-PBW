@extends('layouts.app')

@section('title', 'Dashboard Pembeli - Preloved UNIMUS')

@section('content')

<style>
/* ===================================
   DASHBOARD PEMBELI UNIMUSMART
=================================== */

.buyer-dashboard {
    min-height: 80vh;
    padding: 45px 0 70px;
    background: #f7f8f6;
}

.buyer-dashboard .container {
    width: 92%;
    max-width: 1150px;
    margin: auto;
}

.buyer-hero {
    position: relative;
    overflow: hidden;
    padding: 42px;
    border-radius: 20px;
    background: linear-gradient(120deg, #173d32, #23634a);
    color: white;
}

.buyer-hero::after {
    content: " ";
    position: absolute;
    width: 240px;
    height: 240px;
    right: -65px;
    top: -100px;
    border: 35px solid rgba(255,255,255,0.07);
    border-radius: 50%;
}

.buyer-hero-label {
    display: inline-block;
    margin-bottom: 15px;
    padding: 7px 13px;
    border: 1px solid rgba(255,255,255,0.25);
    border-radius: 30px;
    background: rgba(255,255,255,0.1);
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.5px;
}

.buyer-hero h1 {
    margin-bottom: 12px;
    color: white;
    font-size: clamp(25px, 4vw, 36px);
    font-weight: 800;
}

.buyer-hero p {
    max-width: 600px;
    margin-bottom: 25px;
    color: #e0eee5;
    font-size: 15px;
    line-height: 1.7;
}

.buyer-main-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 13px 22px;
    border-radius: 9px;
    background: white;
    color: #174c3b;
    font-weight: 800;
    text-decoration: none;
    transition: 0.2s;
}

.buyer-main-button:hover {
    background: #e6f2eb;
    color: #10392d;
    transform: translateY(-2px);
}

/* QUICK MENU */

.buyer-section {
    margin-top: 38px;
}

.buyer-section-heading {
    margin-bottom: 20px;
}

.buyer-section-heading h2 {
    margin-bottom: 6px;
    color: #173d32;
    font-size: 23px;
    font-weight: 800;
}

.buyer-section-heading p {
    color: #778078;
    font-size: 14px;
}

.buyer-menu-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.buyer-menu-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 23px;
    border: 1px solid #e5ebe5;
    border-radius: 14px;
    background: white;
    color: inherit;
    text-decoration: none;
    transition: 0.2s;
}

.buyer-menu-card:hover {
    transform: translateY(-4px);
    border-color: #b9d4c1;
    box-shadow: 0 9px 22px rgba(23,61,50,0.07);
}

.buyer-menu-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 52px;
    height: 52px;
    flex-shrink: 0;
    border-radius: 13px;
    background: #e6f2eb;
    font-size: 25px;
}

.buyer-menu-card h3 {
    margin-bottom: 5px;
    color: #173d32;
    font-size: 15px;
    font-weight: 800;
}

.buyer-menu-card p {
    margin: 0;
    color: #778078;
    font-size: 12px;
    line-height: 1.5;
}

/* CATEGORY */

.buyer-category-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 13px;
}

.buyer-category-card {
    padding: 20px 12px;
    border: 1px solid #e5ebe5;
    border-radius: 12px;
    background: white;
    color: #174c3b;
    text-align: center;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    transition: 0.2s;
}

.buyer-category-card:hover {
    background: #e6f2eb;
    border-color: #b9d4c1;
}

.buyer-category-card span {
    display: block;
    margin-bottom: 9px;
    font-size: 27px;
}

/* GUIDE */

.buyer-guide {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.buyer-guide-card {
    padding: 24px;
    border: 1px solid #e5ebe5;
    border-radius: 14px;
    background: white;
}

.buyer-guide-number {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    margin-bottom: 14px;
    border-radius: 10px;
    background: #e6f2eb;
    color: #174c3b;
    font-weight: 800;
}

.buyer-guide-card h3 {
    margin-bottom: 8px;
    color: #173d32;
    font-size: 16px;
    font-weight: 800;
}

.buyer-guide-card p {
    margin: 0;
    color: #778078;
    font-size: 13px;
    line-height: 1.7;
}

/* LOGOUT */

.buyer-logout {
    display: flex;
    justify-content: flex-end;
    margin-top: 35px;
}

.buyer-logout button {
    padding: 11px 20px;
    border: 1px solid #e6caca;
    border-radius: 9px;
    background: white;
    color: #b83c32;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.buyer-logout button:hover {
    background: #fdecea;
}

/* RESPONSIVE */

@media (max-width: 850px) {
    .buyer-menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .buyer-category-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .buyer-dashboard {
        padding: 28px 0 50px;
    }

    .buyer-hero {
        padding: 28px 22px;
    }

    .buyer-menu-grid,
    .buyer-guide {
        grid-template-columns: 1fr;
    }

    .buyer-category-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .buyer-menu-card {
        padding: 17px;
    }

    .buyer-section-heading h2 {
        font-size: 20px;
    }
}
</style>

<section class="buyer-dashboard">
    <div class="container">

        <!-- WELCOME -->
        <div class="buyer-hero">
            <span class="buyer-hero-label">
                DASHBOARD PEMBELI
            </span>

            <h1>
                Halo, {{ Auth::user()->name }}!
            </h1>

            <p>
                Selamat datang di UNIMUSMART.
                Temukan barang preloved favoritmu dengan mudah,
                aman, dan terjangkau di lingkungan mahasiswa UNIMUS.
            </p>

            <a href="{{ route('barang.katalog') }}" class="buyer-main-button">
                Mulai Belanja &rarr;
            </a>
        </div>

        <!-- QUICK MENU -->
        <div class="buyer-section">

            <div class="buyer-section-heading">
                <h2>Akses Cepat</h2>
                <p>Pilih menu yang ingin kamu kunjungi.</p>
            </div>

            <div class="buyer-menu-grid">

                <a href="{{ route('barang.katalog') }}"
                   class="buyer-menu-card">
                    <span class="buyer-menu-icon">🛍️</span>
                    <div>
                        <h3>Katalog Barang</h3>
                        <p>Cari barang yang kamu butuhkan.</p>
                    </div>
                </a>

                <a href="{{ route('chat.index') }}"
                   class="buyer-menu-card">
                    <span class="buyer-menu-icon">💬</span>
                    <div>
                        <h3>Pesan Saya</h3>
                        <p>Hubungi penjual dan lihat percakapan.</p>
                    </div>
                </a>

                <a href="{{ route('bantuan') }}"
                   class="buyer-menu-card">
                    <span class="buyer-menu-icon">💡</span>
                    <div>
                        <h3>Pusat Bantuan</h3>
                        <p>Pelajari panduan penggunaan website.</p>
                    </div>
                </a>

            </div>
        </div>

        <!-- CATEGORY -->
        <div class="buyer-section">

            <div class="buyer-section-heading">
                <h2>Jelajahi Kategori</h2>
                <p>Temukan barang berdasarkan kategori favoritmu.</p>
            </div>

            <div class="buyer-category-grid">

                <a href="{{ route('barang.katalog') }}?kategori=Elektronik"
                   class="buyer-category-card">
                    <span>💻</span>
                    Elektronik
                </a>

                <a href="{{ route('barang.katalog') }}?kategori=Buku"
                   class="buyer-category-card">
                    <span>📚</span>
                    Buku
                </a>

                <a href="{{ route('barang.katalog') }}?kategori=Pakaian"
                   class="buyer-category-card">
                    <span>👕</span>
                    Pakaian
                </a>

                <a href="{{ route('barang.katalog') }}?kategori=Aksesori"
                   class="buyer-category-card">
                    <span>🎒</span>
                    Aksesori
                </a>

                <a href="{{ route('barang.katalog') }}?kategori=Lainnya"
                   class="buyer-category-card">
                    <span>📦</span>
                    Lainnya
                </a>

            </div>
        </div>

        <!-- GUIDE -->
        <div class="buyer-section">

            <div class="buyer-section-heading">
                <h2>Bagaimana Cara Belanja?</h2>
                <p>Ikuti langkah sederhana untuk menemukan barang.</p>
            </div>

            <div class="buyer-guide">

                <div class="buyer-guide-card">
                    <span class="buyer-guide-number">01</span>
                    <h3>Temukan Barang</h3>
                    <p>
                        Cari barang yang kamu inginkan melalui katalog
                        dan gunakan filter untuk memudahkan pencarian.
                    </p>
                </div>

                <div class="buyer-guide-card">
                    <span class="buyer-guide-number">02</span>
                    <h3>Hubungi Penjual</h3>
                    <p>
                        Lihat detail barang dan tanyakan informasi
                        lebih lanjut kepada penjual melalui fitur chat.
                    </p>
                </div>

                <div class="buyer-guide-card">
                    <span class="buyer-guide-number">03</span>
                    <h3>Sepakati Transaksi</h3>
                    <p>
                        Diskusikan kondisi barang dan metode transaksi
                        sebelum menyelesaikan pembelian.
                    </p>
                </div>

            </div>
        </div>

        <!-- LOGOUT -->
        <div class="buyer-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    Keluar dari Akun
                </button>
            </form>
        </div>

    </div>
</section>

@endsection

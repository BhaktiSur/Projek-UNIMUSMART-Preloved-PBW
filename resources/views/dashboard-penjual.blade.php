@extends('layouts.app')

@section('title', 'Dashboard Penjual - Preloved UNIMUS')

@section('content')

@php
    $products = $products ?? collect();

    $totalBarang = $totalBarang ?? $products->count();

    $barangTersedia = $barangTersedia
        ?? $products->where('status', 'tersedia')->count();

    $barangTerjual = $barangTerjual
        ?? $products->where('status', 'terjual')->count();
@endphp

<style>
/* =====================================
   DASHBOARD PENJUAL UNIMUSMART
===================================== */

.seller-modern-dashboard {
    min-height: 80vh;
    padding: 45px 0 75px;
    background: #f7f8f6;
}

.seller-modern-dashboard .container {
    width: 92%;
    max-width: 1200px;
    margin: auto;
}

/* WELCOME */

.seller-modern-welcome {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 35px;
    margin-bottom: 30px;
    border-radius: 18px;
    background: linear-gradient(120deg, #173d32, #23634a);
    color: white;
}

.seller-modern-label {
    display: inline-block;
    margin-bottom: 12px;
    color: #c7e6d2;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 1.7px;
}

.seller-modern-welcome h1 {
    margin-bottom: 9px;
    color: white;
    font-size: clamp(25px, 4vw, 34px);
    font-weight: 800;
}

.seller-modern-welcome p {
    margin: 0;
    color: #e0eee5;
    font-size: 14px;
    line-height: 1.7;
}

.seller-modern-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    padding: 13px 20px;
    border-radius: 9px;
    background: white;
    color: #174c3b;
    font-size: 14px;
    font-weight: 800;
    text-decoration: none;
    transition: 0.2s;
}

.seller-modern-primary:hover {
    background: #e6f2eb;
    color: #10392d;
    transform: translateY(-2px);
}

/* ALERT */

.seller-modern-alert {
    margin-bottom: 23px;
    padding: 15px 18px;
    border: 1px solid #cce4d4;
    border-radius: 10px;
    background: #e6f2eb;
    color: #174c3b;
}

/* STATISTICS */

.seller-modern-statistics {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 19px;
    margin-bottom: 35px;
}

.seller-modern-stat-card {
    display: flex;
    align-items: center;
    gap: 17px;
    padding: 24px;
    border: 1px solid #e5ebe5;
    border-radius: 14px;
    background: white;
    box-shadow: 0 4px 17px rgba(23,61,50,0.04);
}

.seller-modern-stat-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 54px;
    height: 54px;
    flex-shrink: 0;
    border-radius: 13px;
    background: #e6f2eb;
    font-size: 25px;
}

.seller-modern-stat-card p {
    margin: 0 0 5px;
    color: #778078;
    font-size: 13px;
}

.seller-modern-stat-card h2 {
    margin: 0;
    color: #174c3b;
    font-size: 28px;
    font-weight: 800;
}

/* PRODUCT SECTION */

.seller-modern-products {
    padding: 28px;
    border: 1px solid #e5ebe5;
    border-radius: 16px;
    background: white;
    box-shadow: 0 4px 17px rgba(23,61,50,0.04);
}

.seller-modern-products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.seller-modern-products-header h2 {
    margin-bottom: 6px;
    color: #173d32;
    font-size: 23px;
    font-weight: 800;
}

.seller-modern-products-header p {
    margin: 0;
    color: #778078;
    font-size: 13px;
}

.seller-modern-add-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 11px 17px;
    border-radius: 9px;
    background: #174c3b;
    color: white;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: 0.2s;
}

.seller-modern-add-button:hover {
    background: #10392d;
    color: white;
}

/* PRODUCT GRID */

.seller-modern-product-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    align-items: stretch;
    gap: 20px;
}

.seller-modern-product-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #e5ebe5;
    border-radius: 13px;
    background: white;
    transition: 0.25s;
}

.seller-modern-product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 9px 22px rgba(23,61,50,0.08);
}

.seller-modern-product-image {
    position: relative;
    height: 190px;
    overflow: hidden;
    background: #edf1ed;
}

.seller-modern-product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.3s;
}

.seller-modern-product-card:hover .seller-modern-product-image img {
    transform: scale(1.04);
}

.seller-modern-no-image {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    color: #778078;
    font-size: 13px;
}

.seller-modern-product-info {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 17px;
}

.seller-modern-category {
    color: #668071;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: 0.7px;
    text-transform: uppercase;
}

.seller-modern-product-info h3 {
    min-height: 44px;
    margin: 9px 0;
    color: #263c30;
    font-size: 16px;
    font-weight: 800;
    line-height: 1.4;
}

.seller-modern-price {
    margin-bottom: 13px;
    color: #174c3b;
    font-size: 19px;
    font-weight: 800;
}

/* STATUS */

.seller-modern-status {
    display: inline-flex;
    align-self: flex-start;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
}

.seller-modern-status.available {
    background: #e6f2eb;
    color: #174c3b;
}

.seller-modern-status.sold {
    background: #fdecea;
    color: #b83c32;
}

/* PRODUCT ACTIONS */

.seller-modern-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: auto;
    padding-top: 17px;
}

.seller-modern-actions a {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 39px;
    padding: 9px 12px;
    border-radius: 8px;
    background: #e6f2eb;
    color: #174c3b;
    font-size: 13px;
    font-weight: 700;
    text-align: center;
    text-decoration: none;
    transition: 0.2s;
}

.seller-modern-actions a:hover {
    background: #d4e9dc;
}

.seller-modern-delete-form {
    width: 100%;
    margin: 0;
}

.seller-modern-delete-button {
    display: block;
    width: 100%;
    min-height: 39px;
    padding: 9px 12px;
    border: none;
    border-radius: 8px;
    background: #fdecea;
    color: #b83c32;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.seller-modern-delete-button:hover {
    background: #b83c32;
    color: white;
}

/* EMPTY STATE */

.seller-modern-empty {
    padding: 55px 20px;
    border: 1px dashed #cbd8ce;
    border-radius: 13px;
    background: #fbfcfb;
    text-align: center;
}

.seller-modern-empty span {
    font-size: 43px;
}

.seller-modern-empty h3 {
    margin: 13px 0 7px;
    color: #173d32;
    font-size: 20px;
}

.seller-modern-empty p {
    margin-bottom: 20px;
    color: #778078;
    font-size: 14px;
}

.seller-modern-empty a {
    display: inline-block;
    padding: 11px 19px;
    border-radius: 9px;
    background: #174c3b;
    color: white;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

/* QUICK MENU */

.seller-modern-quick-menu {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 25px;
}

.seller-modern-quick-menu a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 19px;
    border: 1px solid #e5ebe5;
    border-radius: 9px;
    background: white;
    color: #174c3b;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: 0.2s;
}

.seller-modern-quick-menu a:hover {
    background: #e6f2eb;
}

/* RESPONSIVE TABLET */

@media (max-width: 950px) {
    .seller-modern-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* RESPONSIVE HP */

@media (max-width: 650px) {
    .seller-modern-dashboard {
        padding: 28px 0 50px;
    }

    .seller-modern-welcome {
        align-items: flex-start;
        flex-direction: column;
        padding: 27px 22px;
    }

    .seller-modern-primary {
        width: 100%;
    }

    .seller-modern-statistics {
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .seller-modern-stat-card {
        padding: 19px;
    }

    .seller-modern-products {
        padding: 18px;
    }

    .seller-modern-products-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .seller-modern-add-button {
        width: 100%;
    }

    .seller-modern-product-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .seller-modern-product-image {
        height: 220px;
    }

    .seller-modern-quick-menu {
        flex-direction: column;
    }

    .seller-modern-quick-menu a {
        justify-content: center;
    }
}
</style>

<section class="seller-modern-dashboard">
    <div class="container">

        <!-- WELCOME -->
        <div class="seller-modern-welcome">

            <div>
                <span class="seller-modern-label">
                    DASHBOARD PENJUAL
                </span>

                <h1>
                    Halo, {{ Auth::user()->name }}!
                </h1>

                <p>
                    Selamat datang kembali.
                    Kelola barang jualanmu dengan mudah di UNIMUSMART.
                </p>
            </div>

            <a href="{{ route('barang.create') }}"
               class="seller-modern-primary">
                + Jual Barang
            </a>

        </div>

        <!-- NOTIFICATION -->
        @if(session('success'))
            <div class="seller-modern-alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="seller-modern-alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- STATISTICS -->
        <div class="seller-modern-statistics">

            <div class="seller-modern-stat-card">
                <span class="seller-modern-stat-icon">📦</span>

                <div>
                    <p>Total Barang</p>
                    <h2>{{ $totalBarang }}</h2>
                </div>
            </div>

            <div class="seller-modern-stat-card">
                <span class="seller-modern-stat-icon">🟢</span>

                <div>
                    <p>Barang Tersedia</p>
                    <h2>{{ $barangTersedia }}</h2>
                </div>
            </div>

            <div class="seller-modern-stat-card">
                <span class="seller-modern-stat-icon">✅</span>

                <div>
                    <p>Barang Terjual</p>
                    <h2>{{ $barangTerjual }}</h2>
                </div>
            </div>

        </div>

        <!-- MY PRODUCTS -->
        <div class="seller-modern-products">

            <div class="seller-modern-products-header">

                <div>
                    <h2>Barang Saya</h2>
                    <p>Kelola semua barang yang sudah kamu unggah.</p>
                </div>

                <a href="{{ route('barang.create') }}"
                   class="seller-modern-add-button">
                    + Tambah Barang
                </a>

            </div>

            @if($products->count() > 0)

                <div class="seller-modern-product-grid">

                    @foreach($products as $product)

                        <article class="seller-modern-product-card">

                            <!-- PRODUCT IMAGE -->
                            <div class="seller-modern-product-image">

                                @if($product->gambar)
                                    <img
                                        src="{{ asset('storage/' . $product->gambar) }}"
                                        alt="{{ $product->nama }}">
                                @else
                                    <div class="seller-modern-no-image">
                                        Foto belum tersedia
                                    </div>
                                @endif

                            </div>

                            <!-- PRODUCT INFORMATION -->
                            <div class="seller-modern-product-info">

                                <span class="seller-modern-category">
                                    {{ $product->kategori }}
                                </span>

                                <h3>
                                    {{ $product->nama }}
                                </h3>

                                <p class="seller-modern-price">
                                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                                </p>

                                <span class="seller-modern-status {{ $product->status === 'terjual' ? 'sold' : 'available' }}">
                                    {{ ucfirst($product->status) }}
                                </span>

                                <!-- ACTION BUTTONS -->
                                <div class="seller-modern-actions">

                                    <a href="{{ route('barang.detail', $product->id) }}">
                                        Lihat Detail
                                    </a>

                                    <a href="{{ route('barang.edit', $product->id) }}">
                                        Edit Barang
                                    </a>

                                    <form
                                        action="{{ route('barang.destroy', $product->id) }}"
                                        method="POST"
                                        class="seller-modern-delete-form"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus barang ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="seller-modern-delete-button">
                                            Hapus Barang
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <!-- EMPTY STATE -->
                <div class="seller-modern-empty">

                    <span>📦</span>

                    <h3>Belum Ada Barang</h3>

                    <p>
                        Kamu belum mengunggah barang untuk dijual.
                        Mulai tawarkan barang preloved milikmu sekarang.
                    </p>

                    <a href="{{ route('barang.create') }}">
                        Mulai Jual Barang
                    </a>

                </div>

            @endif

        </div>

        <!-- QUICK MENU -->
        <div class="seller-modern-quick-menu">

            <a href="{{ route('chat.index') }}">
                💬 Chat Pembeli
            </a>

            <a href="{{ route('barang.katalog') }}">
                🛍️ Lihat Katalog
            </a>

        </div>

    </div>
</section>

@endsection

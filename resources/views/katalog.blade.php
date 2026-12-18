
@extends('layouts.app')

@section('title', 'Katalog Barang - Preloved UNIMUS')

@section('content')

@php
    $keyword = strtolower(trim(request('q', '')));
    $categoryFilter = request('kategori', '');
    $conditionFilter = request('kondisi', '');
    $statusFilter = request('status', '');
    $sortFilter = request('urutkan', 'terbaru');

    $filteredProducts = $products->filter(function ($product) use (
        $keyword,
        $categoryFilter,
        $conditionFilter,
        $statusFilter
    ) {
        $nama = strtolower($product->nama ?? '');
        $deskripsi = strtolower($product->deskripsi ?? '');

        $matchesKeyword = $keyword === ''
            || str_contains($nama, $keyword)
            || str_contains($deskripsi, $keyword);

        $matchesCategory = $categoryFilter === ''
            || $product->kategori === $categoryFilter;

        $matchesCondition = $conditionFilter === ''
            || $product->kondisi === $conditionFilter;

        $matchesStatus = $statusFilter === ''
            || $product->status === $statusFilter;

        return $matchesKeyword
            && $matchesCategory
            && $matchesCondition
            && $matchesStatus;
    });

    if ($sortFilter === 'termurah') {
        $filteredProducts = $filteredProducts->sortBy('harga');
    } elseif ($sortFilter === 'termahal') {
        $filteredProducts = $filteredProducts->sortByDesc('harga');
    } else {
        $filteredProducts = $filteredProducts->sortByDesc('created_at');
    }

    $filteredProducts = $filteredProducts->values();
@endphp

<style>
/* ===================================
   UNIMUSMART CATALOG - MODERN MINIMALIS
=================================== */

.catalog-page {
    padding: 55px 0 80px;
    min-height: 80vh;
    background: #f7f8f6;
}

.catalog-page .container {
    max-width: 1200px;
    width: 92%;
    margin: auto;
}

/* HEADER */

.catalog-heading {
    max-width: 720px;
    margin: 0 auto 38px;
    text-align: center;
}

.catalog-label {
    display: inline-block;
    margin-bottom: 12px;
    color: #174c3b;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 2px;
}

.catalog-heading h1 {
    margin-bottom: 12px;
    color: #173d32;
    font-size: clamp(28px, 4vw, 40px);
    font-weight: 800;
}

.catalog-heading p {
    color: #737c76;
    font-size: 15px;
    line-height: 1.7;
}

.catalog-alert {
    margin-bottom: 25px;
    padding: 15px 20px;
    border-radius: 10px;
    background: #e6f2eb;
    color: #174c3b;
}

/* SEARCH AND FILTER */

.catalog-filter-form {
    display: block !important;
    width: 100%;
    margin-bottom: 40px;
    padding: 25px;
    border: 1px solid #e8ece8;
    border-radius: 16px;
    background: white;
    box-shadow: 0 5px 22px rgba(23, 61, 50, 0.05);
    box-sizing: border-box;
}

.catalog-filter-form * {
    box-sizing: border-box;
}

.catalog-search {
    display: grid !important;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    width: 100%;
    gap: 12px;
    margin-bottom: 23px;
}

.catalog-search input {
    display: block;
    width: 100%;
    min-width: 0;
    height: 48px;
    padding: 0 16px;
    border: 1px solid #dfe6df;
    border-radius: 9px;
    outline: none;
    background: #fafbfa;
    color: #263c30;
    font-size: 14px;
}

.catalog-search input:focus {
    border-color: #174c3b;
    box-shadow: 0 0 0 3px rgba(23, 76, 59, 0.09);
}

.catalog-search button {
    height: 48px;
    padding: 0 24px;
    border: none;
    border-radius: 9px;
    background: #174c3b;
    color: white;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    white-space: nowrap;
    transition: 0.2s;
}

.catalog-search button:hover {
    background: #10392d;
}

/* FILTER GRID */

.catalog-filter-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    width: 100%;
    gap: 16px;
}

.catalog-filter-group {
    display: flex !important;
    flex-direction: column;
    width: 100%;
    min-width: 0;
    gap: 8px;
}

.catalog-filter-group label {
    color: #33483c;
    font-size: 13px;
    font-weight: 700;
}

.catalog-filter-group select {
    display: block;
    width: 100%;
    height: 46px;
    padding: 0 12px;
    border: 1px solid #dfe6df;
    border-radius: 9px;
    background: #fafbfa;
    color: #45544b;
    font-size: 13px;
    outline: none;
    cursor: pointer;
}

.catalog-filter-group select:focus {
    border-color: #174c3b;
    box-shadow: 0 0 0 3px rgba(23, 76, 59, 0.09);
}

/* FILTER BUTTONS */

.catalog-filter-actions {
    display: flex !important;
    flex-direction: row;
    align-items: center;
    gap: 12px;
    margin-top: 23px;
}

.catalog-apply-btn {
    min-height: 44px;
    padding: 0 22px;
    border: none;
    border-radius: 9px;
    background: #174c3b;
    color: white;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s;
}

.catalog-apply-btn:hover {
    background: #10392d;
}

.catalog-reset-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 44px;
    padding: 0 20px;
    border: 1px solid #dfe6df;
    border-radius: 9px;
    color: #174c3b;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    transition: 0.2s;
}

.catalog-reset-btn:hover {
    background: #e6f2eb;
}

/* PRODUCT HEADING */

.catalog-result-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 23px;
}

.catalog-result-heading h2 {
    margin-bottom: 5px;
    color: #173d32;
    font-size: 24px;
    font-weight: 800;
}

.catalog-result-heading p {
    color: #737c76;
    font-size: 14px;
}

/* PRODUCT GRID */

.catalog-product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    align-items: stretch;
    gap: 22px;
}

.catalog-product-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #e8ece8;
    border-radius: 14px;
    background: white;
    transition: transform 0.25s, box-shadow 0.25s;
}

.catalog-product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(23, 61, 50, 0.11);
}

.catalog-card-link {
    display: block;
    flex: 1;
    color: inherit;
    text-decoration: none;
}

/* PRODUCT IMAGE */

.catalog-product-image {
    position: relative;
    width: 100%;
    height: 210px;
    overflow: hidden;
    background: #edf1ed;
}

.catalog-product-image img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.catalog-product-card:hover .catalog-product-image img {
    transform: scale(1.05);
}

/* PRODUCT STATUS */

.catalog-status {
    position: absolute;
    top: 12px;
    left: 12px;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 800;
}

.catalog-status.status-available {
    background: #e6f2eb;
    color: #174c3b;
}

.catalog-status.status-sold {
    background: #fdecea;
    color: #b83c32;
}

/* PRODUCT INFORMATION */

.catalog-product-info {
    padding: 17px;
}

.catalog-category {
    color: #668071;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.catalog-product-info h3 {
    min-height: 46px;
    margin: 9px 0;
    color: #263c30;
    font-size: 17px;
    font-weight: 750;
    line-height: 1.4;
}

.catalog-product-price {
    margin-bottom: 13px;
    color: #174c3b;
    font-size: 19px;
    font-weight: 800;
}

.catalog-product-meta {
    display: flex;
    flex-direction: column;
    gap: 7px;
    padding-top: 12px;
    border-top: 1px solid #edf0ed;
    color: #778078;
    font-size: 12px;
}

/* DETAIL BUTTON */

.catalog-card-footer {
    padding: 0 17px 17px;
}

.catalog-card-footer a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 11px 14px;
    border-radius: 8px;
    background: #e6f2eb;
    color: #174c3b;
    font-size: 13px;
    font-weight: 800;
    text-decoration: none;
    transition: 0.2s;
}

.catalog-card-footer a:hover {
    background: #174c3b;
    color: white;
}

/* EMPTY PRODUCTS */

.catalog-empty {
    grid-column: 1 / -1;
    padding: 65px 20px;
    border: 1px dashed #cbd8ce;
    border-radius: 15px;
    background: white;
    text-align: center;
}

.catalog-empty span {
    font-size: 45px;
}

.catalog-empty h3 {
    margin: 15px 0 8px;
    color: #173d32;
    font-size: 22px;
}

.catalog-empty p {
    margin-bottom: 20px;
    color: #737c76;
}

.catalog-empty a {
    display: inline-block;
    padding: 12px 20px;
    border-radius: 9px;
    background: #174c3b;
    color: white;
    font-weight: 700;
    text-decoration: none;
}

.catalog-empty a:hover {
    background: #10392d;
}

/* ===================================
   RESPONSIVE TABLET
=================================== */

@media (max-width: 1000px) {
    .catalog-product-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .catalog-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* ===================================
   RESPONSIVE MOBILE
=================================== */

@media (max-width: 600px) {
    .catalog-page {
        padding: 35px 0 55px;
    }

    .catalog-page .container {
        width: 92%;
    }

    .catalog-heading {
        margin-bottom: 28px;
    }

    .catalog-filter-form {
        padding: 17px;
    }

    .catalog-search {
        grid-template-columns: 1fr;
    }

    .catalog-search button {
        width: 100%;
    }

    .catalog-filter-grid {
        grid-template-columns: 1fr;
    }

    .catalog-filter-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .catalog-apply-btn,
    .catalog-reset-btn {
        width: 100%;
        text-align: center;
    }

    .catalog-product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .catalog-product-image {
        height: 150px;
    }

    .catalog-product-info {
        padding: 12px;
    }

    .catalog-product-info h3 {
        min-height: 40px;
        font-size: 14px;
    }

    .catalog-product-price {
        font-size: 15px;
    }

    .catalog-product-meta {
        font-size: 11px;
    }

    .catalog-card-footer {
        padding: 0 12px 12px;
    }

    .catalog-card-footer a {
        padding: 9px;
        font-size: 12px;
    }
}

@media (max-width: 380px) {
    .catalog-product-grid {
        grid-template-columns: 1fr;
    }

    .catalog-product-image {
        height: 210px;
    }
}
</style>

<section class="catalog-page">
    <div class="container">

        <!-- HEADER -->
        <div class="catalog-heading">
            <span class="catalog-label">UNIMUSMART MARKETPLACE</span>

            <h1>Temukan Barang Favoritmu</h1>

            <p>
                Jelajahi berbagai barang preloved dari mahasiswa UNIMUS.
                Temukan barang berkualitas dengan harga bersahabat.
            </p>
        </div>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="catalog-alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- SEARCH AND FILTER -->
        <form action="{{ route('barang.katalog') }}"
              method="GET"
              class="catalog-filter-form">

            <!-- SEARCH -->
            <div class="catalog-search">

                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari nama atau deskripsi barang..."
                    aria-label="Cari barang">

                <button type="submit">
                    Cari Barang
                </button>

            </div>

            <!-- FILTER -->
            <div class="catalog-filter-grid">

                <div class="catalog-filter-group">
                    <label for="kategori">Kategori Barang</label>

                    <select name="kategori" id="kategori">
                        <option value="">Semua Kategori</option>

                        @foreach ([
                            'Elektronik',
                            'Buku',
                            'Pakaian',
                            'Aksesori',
                            'Lainnya'
                        ] as $category)

                            <option value="{{ $category }}"
                                {{ $categoryFilter === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <div class="catalog-filter-group">
                    <label for="kondisi">Kondisi Barang</label>

                    <select name="kondisi" id="kondisi">
                        <option value="">Semua Kondisi</option>

                        @foreach ([
                            'Baru',
                            'Bekas - Sangat Baik',
                            'Bekas - Baik',
                            'Bekas - Cukup'
                        ] as $condition)

                            <option value="{{ $condition }}"
                                {{ $conditionFilter === $condition ? 'selected' : '' }}>
                                {{ $condition }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <div class="catalog-filter-group">
                    <label for="status">Status Barang</label>

                    <select name="status" id="status">
                        <option value="">Semua Status</option>

                        <option value="tersedia"
                            {{ $statusFilter === 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>

                        <option value="terjual"
                            {{ $statusFilter === 'terjual' ? 'selected' : '' }}>
                            Terjual
                        </option>
                    </select>
                </div>

                <div class="catalog-filter-group">
                    <label for="urutkan">Urutkan Barang</label>

                    <select name="urutkan" id="urutkan">
                        <option value="terbaru"
                            {{ $sortFilter === 'terbaru' ? 'selected' : '' }}>
                            Terbaru
                        </option>

                        <option value="termurah"
                            {{ $sortFilter === 'termurah' ? 'selected' : '' }}>
                            Harga Terendah
                        </option>

                        <option value="termahal"
                            {{ $sortFilter === 'termahal' ? 'selected' : '' }}>
                            Harga Tertinggi
                        </option>
                    </select>
                </div>

            </div>

            <!-- FILTER ACTION -->
            <div class="catalog-filter-actions">

                <button type="submit" class="catalog-apply-btn">
                    Terapkan Filter
                </button>

                <a href="{{ route('barang.katalog') }}"
                   class="catalog-reset-btn">
                    Reset Filter
                </a>

            </div>

        </form>

        <!-- PRODUCT HEADING -->
        <div class="catalog-result-heading">
            <div>
                <h2>Semua Barang</h2>

                <p>
                    Menampilkan {{ $filteredProducts->count() }} barang.
                </p>
            </div>
        </div>

        <!-- PRODUCT GRID -->
        <div class="catalog-product-grid">

            @forelse ($filteredProducts as $product)

                <article class="catalog-product-card">

                    <a href="{{ route('barang.detail', $product->id) }}"
                       class="catalog-card-link">

                        <!-- IMAGE -->
                        <div class="catalog-product-image">

                            @if (
                                $product->gambar &&
                                \Illuminate\Support\Facades\Storage::disk('public')->exists($product->gambar)
                            )
                                <img
                                    src="{{ asset('storage/' . $product->gambar) }}"
                                    alt="{{ $product->nama }}">
                            @else
                                <img
                                    src="https://placehold.co/500x400?text=Foto+Belum+Tersedia"
                                    alt="Foto belum tersedia">
                            @endif

                            <!-- STATUS -->
                            <span class="catalog-status {{ $product->status === 'terjual' ? 'status-sold' : 'status-available' }}">
                                {{ ucfirst($product->status) }}
                            </span>

                        </div>

                        <!-- INFORMATION -->
                        <div class="catalog-product-info">

                            <span class="catalog-category">
                                {{ $product->kategori }}
                            </span>

                            <h3>
                                {{ $product->nama }}
                            </h3>

                            <p class="catalog-product-price">
                                Rp{{ number_format($product->harga, 0, ',', '.') }}
                            </p>

                            <div class="catalog-product-meta">
                                <span>
                                    Kondisi: {{ $product->kondisi }}
                                </span>

                                <span>
                                    Lokasi: {{ $product->lokasi }}
                                </span>
                            </div>

                        </div>

                    </a>

                    <!-- DETAIL BUTTON -->
                    <div class="catalog-card-footer">
                        <a href="{{ route('barang.detail', $product->id) }}">
                            Lihat Detail
                            <span>&rarr;</span>
                        </a>
                    </div>

                </article>

            @empty

                <div class="catalog-empty">

                    <span>🔍</span>

                    <h3>Barang Tidak Ditemukan</h3>

                    <p>
                        Belum ada barang yang sesuai dengan pencarian
                        atau filter yang kamu pilih.
                    </p>

                    <a href="{{ route('barang.katalog') }}">
                        Lihat Semua Barang
                    </a>

                </div>

            @endforelse

        </div>

    </div>
</section>

@endsection

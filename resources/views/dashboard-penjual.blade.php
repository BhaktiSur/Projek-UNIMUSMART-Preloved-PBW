
@extends('layouts.app')

@section('title', 'Dashboard Penjual - Preloved UNIMUS')

@section('content')
<section class="seller-dashboard">
    <div class="container">

        <div class="seller-welcome">
            <div>
                <span class="seller-label">DASHBOARD PENJUAL</span>
                <h1>Halo, {{ Auth::user()->name }}!</h1>
                <p>Selamat datang kembali. Kelola barang jualanmu di sini.</p>
            </div>

            <a href="{{ route('barang.create') }}" class="seller-primary-btn">
                + Jual Barang
            </a>
        </div>

            <a href="{{ route('barang.create') }}" class="seller-primary-btn">
                + Jual Barang
            </a>
        </div>

        @if(session('success'))
            <div class="seller-alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="seller-statistics">
            <div class="seller-stat-card">
                <span class="seller-stat-icon">📦</span>
                <div>
                    <p>Total Barang</p>
                    <h2>{{ $totalBarang }}</h2>
                </div>
            </div>

            <div class="seller-stat-card">
                <span class="seller-stat-icon">🟢</span>
                <div>
                    <p>Barang Tersedia</p>
                    <h2>{{ $barangTersedia }}</h2>
                </div>
            </div>

            <div class="seller-stat-card">
                <span class="seller-stat-icon">✅</span>
                <div>
                    <p>Barang Terjual</p>
                    <h2>{{ $barangTerjual }}</h2>
                </div>
            </div>
        </div>

        <div class="seller-products">
            <div class="seller-products-header">
                <div>
                    <h2>Barang Saya</h2>
                    <p>Daftar barang yang sudah kamu unggah.</p>
                </div>

                <a href="{{ route('barang.create') }}" class="seller-secondary-btn">
                    + Tambah Barang
                </a>
            </div>

            @if($products->count() > 0)
                <div class="seller-product-grid">
                    @foreach($products as $product)
                        <div class="seller-product-card">

                           @if ($product->gambar)
                                <img
                                    src="{{ asset('storage/' . $product->gambar) }}"
                                    alt="{{ $product->nama }}"
                                >
                            @else
                                <div class="seller-no-image">
                                    Belum ada gambar
                                </div>
                            @endif

                            <div class="seller-product-info">
                                <span class="seller-category">
                                    {{ $product->kategori }}
                                </span>

                                <h3>{{ $product->nama }}</h3>

                                <p class="seller-price">
                                    Rp{{ number_format($product->harga, 0, ',', '.') }}
                                </p>

                                <span class="seller-status {{ $product->status === 'terjual' ? 'sold' : 'available' }}">
                                    {{ ucfirst($product->status) }}
                                </span>

                                <div class="seller-product-actions">
                                    <a href="{{ route('barang.detail', $product->id) }}">
                                        Lihat Detail
                                    </a>

                                    <a href="{{ route('barang.edit', $product->id) }}">
                                        Edit Barang
                                    </a>

                                    <form
                                        action="{{ route('barang.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="seller-delete-btn">
                                            Hapus Barang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="seller-empty">
                    <span>📦</span>
                    <h3>Belum Ada Barang</h3>
                    <p>Kamu belum mengunggah barang untuk dijual.</p>

                    <a href="{{ route('barang.create') }}">
                        Mulai Jual Barang
                    </a>
                </div>
            @endif
        </div>

        <div class="seller-quick-menu">
            <a href="{{ route('chat.index') }}">💬 Chat Pembeli</a>
            <a href="{{ route('barang.katalog') }}">🛍️ Lihat Katalog</a>
        </div>

    </div>
</section>
@endsection

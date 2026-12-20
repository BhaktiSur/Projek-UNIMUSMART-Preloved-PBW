@extends('layouts.app')

@section('title', 'Beranda - Preloved UNIMUS')

@section('content')
<section class="hero">
    <div class="container">
        <h1>Temukan Barang Preloved Favoritmu</h1>

        <p>
            Jual dan beli barang preloved dengan mudah
            di lingkungan mahasiswa UNIMUS.
        </p>

        <form action="{{ url('/katalog') }}" method="GET">
            <input
                type="search"
                name="q"
                placeholder="Cari buku, laptop, pakaian, dan lainnya..."
                aria-label="Cari barang">

            <button type="submit">Cari Barang</button>
        </form>

        @auth
        @if(session('active_role', auth()->user()->role) === 'penjual')
        <a href="{{ route('barang.create') }}">
            Mulai Jual Barang
        </a>

        @else
        <form action="{{ route('role.switch') }}" method="POST">
            @csrf
            <input type="hidden" name="role" value="penjual">

            <button type="submit">
                Beralih ke Mode Penjual
            </button>
        </form>
        @endif

        @else
        <a href="{{ route('login', ['active_role' => 'penjual']) }}">
            Masuk untuk Mulai Jual Barang
        </a>
        @endauth
    </div>
</section>

<section class="categories">
    <div class="container">
        <h2>Kategori Barang</h2>

        <div class="category-list">
            <a href="{{ url('/katalog') }}?kategori=Elektronik">
                Elektronik
            </a>

            <a href="{{ url('/katalog') }}?kategori=Buku">
                Buku dan Alat Kuliah
            </a>

            <a href="{{ url('/katalog') }}?kategori=Pakaian">
                Pakaian
            </a>

            <a href="{{ url('/katalog') }}?kategori=Aksesoris">
                Aksesori
            </a>

            <a href="{{ url('/katalog') }}?kategori=Lainnya">
                Lainnya
            </a>
        </div>
    </div>
</section>

<section class="featured-products">
    <div class="container">
        <h2>Barang Pilihan</h2>

        <p>Beberapa barang preloved yang bisa kamu temukan.</p>

        <div class="product-grid">
            @forelse ($products as $product)
            <article class="product-card">

                <a href="{{ route('barang.detail', $product->id) }}">
                    <img
                        src="{{ $product->gambar
                        ? asset('storage/' . $product->gambar)
                        : 'https://placehold.co/400x300?text=Foto+Belum+Tersedia' }}"
                        alt="{{ $product->nama }}">

                    <p>{{ $product->kategori }}</p>

                    <h3>{{ $product->nama }}</h3>

                    <p>
                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                    </p>

                    <p>{{ $product->kondisi }}</p>
                </a>

                <a href="{{ route('barang.detail', $product->id) }}">
                    Lihat Detail
                </a>

            </article>
            @empty
            <p>Belum ada barang yang tersedia saat ini.</p>
            @endforelse
        </div>

        <div class="product-grid">
            @foreach ($products as $product)
            <article class="product-card">
                <a href="{{ route('barang.detail', $product->id) }}">
                    <img
                        src="{{ $product->gambar }}"
                        alt="{{ $product->nama }}">

                    <p>{{ $product->kategori }}</p>

                    <h3>{{ $product->nama }}</h3>

                    <p>
                        Rp{{ number_format($product->harga, 0, ',', '.') }}
                    </p>

                    <p>{{ $product->kondisi }}</p>
                </a>

                <a href="{{ route('barang.detail', $product->id) }}">
                    Lihat Detail
                </a>
            </article>
            @endforeach
        </div>

        <a href="{{ url('/katalog') }}">Lihat Semua Barang</a>
    </div>
</section>

<section class="how-it-works">
    <div class="container">
        <h2>Bagaimana Cara Menggunakannya?</h2>

        <div>
            <h3>1. Temukan Barang</h3>
            <p>Cari barang yang kamu butuhkan melalui katalog.</p>
        </div>

        <div>
            <h3>2. Hubungi Penjual</h3>
            <p>Diskusikan kondisi barang dan metode transaksi.</p>
        </div>

        <div>
            <h3>3. Selesaikan Transaksi</h3>
            <p>Pilih transfer atau COD sesuai kesepakatan.</p>
        </div>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Edit Barang - Preloved UNIMUS')

@section('content')
<section class="sell-page">
    <div class="container">

        <h1>Edit Barang</h1>

        <p>
            Perbarui informasi barang yang kamu jual di Preloved UNIMUS.
        </p>

        @if ($errors->any())
            <div class="unimart-chat-alert">
                <strong>Periksa kembali formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('barang.update', $product->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama">Nama Barang</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama', $product->nama) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">Pilih kategori</option>

                    @foreach ([
                        'Elektronik',
                        'Buku',
                        'Pakaian',
                        'Aksesori',
                        'Lainnya'
                    ] as $kategori)

                        <option value="{{ $kategori }}"
                            {{ old('kategori', $product->kategori) == $kategori ? 'selected' : '' }}>
                            {{ $kategori }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rupiah)</label>
                <input
                    type="number"
                    id="harga"
                    name="harga"
                    value="{{ old('harga', $product->harga) }}"
                    min="0"
                    required>
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi Barang</label>
                <select id="kondisi" name="kondisi" required>
                    <option value="">Pilih kondisi</option>

                    @foreach ([
                        'Baru',
                        'Bekas - Sangat Baik',
                        'Bekas - Baik',
                        'Bekas - Cukup'
                    ] as $kondisi)

                        <option value="{{ $kondisi }}"
                            {{ old('kondisi', $product->kondisi) == $kondisi ? 'selected' : '' }}>
                            {{ $kondisi }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Barang</label>
                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    required>{{ old('deskripsi', $product->deskripsi) }}</textarea>
            </div>

            <div class="form-group">
                <label>Foto Barang Saat Ini</label>

                @if ($product->gambar)
                    <div>
                        <img
                            src="{{ asset('storage/' . $product->gambar) }}"
                            alt="{{ $product->nama }}"
                            style="width: 180px; height: 140px; object-fit: cover; border-radius: 10px;">
                    </div>
                @else
                    <p>Belum ada foto barang.</p>
                @endif
            </div>

            <div class="form-group">
                <label for="gambar">Ganti Foto Barang (Opsional)</label>
                <input
                    type="file"
                    id="gambar"
                    name="gambar"
                    accept="image/jpeg,image/png,image/webp">

                <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi Transaksi</label>
                <input
                    type="text"
                    id="lokasi"
                    name="lokasi"
                    value="{{ old('lokasi', $product->lokasi) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="status">Status Barang</label>
                <select id="status" name="status" required>
                    <option value="tersedia"
                        {{ old('status', $product->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="terjual"
                        {{ old('status', $product->status) == 'terjual' ? 'selected' : '' }}>
                        Terjual
                    </option>
                </select>
            </div>

            <button type="submit">
                Simpan Perubahan
            </button>

            <a href="{{ route('penjual.dashboard') }}">
                Batal
            </a>

        </form>

    </div>
</section>
@endsection

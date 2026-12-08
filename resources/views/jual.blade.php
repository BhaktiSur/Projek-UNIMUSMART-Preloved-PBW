@extends('layouts.app')

@section('title', 'Jual Barang - Preloved UNIMUS')

@section('content')
<section class="sell-page">
    <div class="container">

        <h1>Jual Barang Preloved</h1>

        <p>
            Tawarkan barang yang masih layak pakai kepada
            mahasiswa lain di lingkungan UNIMUS.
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

        <form action="{{ route('barang.store') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="nama">Nama Barang</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Contoh: Buku Pemrograman C++"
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
                            {{ old('kategori') == $kategori ? 'selected' : '' }}>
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
                    value="{{ old('harga') }}"
                    min="0"
                    placeholder="Contoh: 50000"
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
                            {{ old('kondisi') == $kondisi ? 'selected' : '' }}>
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
                    placeholder="Jelaskan kondisi, ukuran, kelengkapan, atau kekurangan barang..."
                    required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="form-group">
                <label for="gambar">Foto Barang</label>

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
                    value="{{ old('lokasi') }}"
                    placeholder="Contoh: Area Kampus UNIMUS"
                    required>
            </div>

            <button type="submit">
                Unggah Barang
            </button>

        </form>

    </div>
</section>
@endsection

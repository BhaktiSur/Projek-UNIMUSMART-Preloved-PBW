@extends('layouts.app')

@section('title', 'Masuk - Preloved UNIMUS')

@section('content')
<section class="auth-page">
    <div class="container">
        <div class="auth-card">
            <h1>Masuk ke Akun</h1>
            <p>
                Masuk untuk mengelola barang dan transaksi
                Preloved UNIMUS.
            </p>

            {{-- Notifikasi berhasil --}}
            @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            {{-- Pesan error --}}
            @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            {{-- Form login --}}
            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        autocomplete="email"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required>
                </div>

                {{-- Pilihan mode login --}}
                <div class="form-group">
                    <label for="active_role">Masuk Sebagai</label>
                    <select id="active_role" name="active_role" required>
                        <option value="pembeli"
                            {{ old('active_role', request('active_role', 'pembeli')) == 'pembeli' ? 'selected' : '' }}>
                            Pembeli
                        </option>

                        <option value="penjual"
                            {{ old('active_role', request('active_role')) == 'penjual' ? 'selected' : '' }}>
                            Penjual
                        </option>
                    </select>
                </div>

                <button type="submit">
                    Masuk
                </button>
            </form>

            <p>
                Belum memiliki akun?
                <a href="{{ url('/register') }}">Daftar sekarang</a>
            </p>

            <p>
                <a href="{{ url('/index') }}">Kembali ke Beranda</a>
            </p>
        </div>
    </div>
</section>
@endsection
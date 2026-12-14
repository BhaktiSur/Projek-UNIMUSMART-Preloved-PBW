@extends('layouts.app')

@section('title', 'Dashboard Pembeli - Preloved UNIMUS')

@section('content')
<div class="container">
    <h1>Dashboard Pembeli</h1>

    <p>Selamat datang, {{ Auth::user()->name }}!</p>
    <p>Kamu login sebagai Pembeli.</p>

    <a href="{{ route('barang.katalog') }}">
        Lihat Katalog Barang
    </a>

    <a href="{{ route('chat.index') }}">
        Chat Penjual
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Penjual - Preloved UNIMUS')

@section('content')
<div class="container">
    <h1>Dashboard Penjual</h1>

    <p>Selamat datang, {{ Auth::user()->name }}!</p>
    <p>Kamu login sebagai Penjual.</p>

    <a href="{{ route('barang.create') }}">
        Jual Barang
    </a>

    <a href="{{ route('chat.index') }}">
        Chat Pembeli
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</div>
@endsection

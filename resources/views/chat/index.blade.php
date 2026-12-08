
@extends('layouts.app')

@section('title', 'Chat - Preloved UNIMUS')

@section('content')

<section class="unimart-chat-page">
    <div class="container">

        <div class="unimart-chat-title">
            <h1>Pesan Saya</h1>
            <p>Daftar percakapan dengan pembeli dan penjual.</p>
        </div>

        <div class="unimart-chat-list">

            @forelse ($conversations as $conversation)

                @php
                    $isBuyer = (int) $conversation->buyer_id === (int) auth()->id();

                    $partner = $isBuyer
                        ? $conversation->seller
                        : $conversation->buyer;

                    $lastMessage = $conversation->latestMessage;
                @endphp

                <a href="{{ route('chat.show', $conversation->id) }}"
                    class="unimart-chat-item">

                    <div class="unimart-chat-avatar">
                        {{ strtoupper(substr($partner->name ?? '?', 0, 1)) }}
                    </div>

                    <div class="unimart-chat-info">

                        <div class="unimart-chat-info-top">
                            <h3>{{ $partner->name ?? 'Pengguna' }}</h3>

                            <span>
                                {{ $lastMessage
                                    ? $lastMessage->created_at->format('H:i')
                                    : '' }}
                            </span>
                        </div>

                        <p class="unimart-chat-product">
                            {{ $conversation->barang->nama ?? 'Barang' }}
                        </p>

                        <p class="unimart-chat-last-message">
                            {{ $lastMessage
                                ? $lastMessage->message
                                : 'Belum ada pesan.' }}
                        </p>

                    </div>
                </a>

            @empty

                <div class="unimart-chat-empty">
                    <h3>Belum Ada Percakapan</h3>

                    <p>
                        Kamu belum memiliki pesan.
                        Silakan buka katalog dan hubungi penjual
                        untuk memulai percakapan.
                    </p>

                    <a href="{{ route('barang.katalog') }}">
                        Lihat Katalog
                    </a>
                </div>

            @endforelse

        </div>

    </div>
</section>

@endsection


@extends('layouts.app')

@section('title', 'Ruang Chat - Preloved UNIMUS')

@section('content')

@php
    $isBuyer = (int) $conversation->buyer_id === (int) auth()->id();

    $partner = $isBuyer
        ? $conversation->seller
        : $conversation->buyer;
@endphp

<section class="unimart-chat-page">
    <div class="container">

        <a href="{{ route('chat.index') }}" class="unimart-chat-back">
            &larr; Kembali ke Pesan
        </a>

        <div class="unimart-chat-room">

            <div class="unimart-chat-room-header">

                <div class="unimart-chat-avatar">
                    {{ strtoupper(substr($partner->name ?? '?', 0, 1)) }}
                </div>

                <div>
                    <h2>{{ $partner->name ?? 'Pengguna' }}</h2>

                    <p>
                        Barang:
                        <a href="{{ route('barang.detail', $conversation->barang->id) }}">
                            {{ $conversation->barang->nama }}
                        </a>
                    </p>
                </div>

            </div>

            <div class="unimart-chat-messages" id="chat-messages">

                @forelse ($conversation->messages as $message)

                    @php
                        $isMine = (int) $message->sender_id === (int) auth()->id();
                    @endphp

                    <div class="unimart-message-row {{ $isMine ? 'mine' : 'theirs' }}">

                        <div class="unimart-message-bubble">

                            <p>{{ $message->message }}</p>

                            <span>
                                {{ $message->created_at->format('d/m/Y H:i') }}
                            </span>

                        </div>

                    </div>

                @empty

                    <div class="unimart-chat-empty-message">
                        <p>Belum ada pesan.</p>
                        <p>Mulai percakapan dengan mengirim pesan pertama.</p>
                    </div>

                @endforelse

            </div>

            <form action="{{ route('chat.send', $conversation->id) }}"
                method="POST"
                class="unimart-chat-form">

                @csrf

                <div class="unimart-chat-input">

                    <textarea
                        name="message"
                        rows="2"
                        maxlength="2000"
                        placeholder="Tulis pesan kamu..."
                        required>{{ old('message') }}</textarea>

                    <button type="submit">
                        Kirim
                    </button>

                </div>

                @error('message')
                    <p class="unimart-chat-error">{{ $message }}</p>
                @enderror

            </form>

        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var chatMessages = document.getElementById('chat-messages');

        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    });
</script>

@endsection

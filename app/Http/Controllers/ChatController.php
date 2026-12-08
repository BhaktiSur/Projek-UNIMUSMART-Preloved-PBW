<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Menampilkan daftar percakapan
    public function index()
    {
        $conversations = Conversation::with([
            'barang',
            'buyer',
            'seller',
            'latestMessage'
        ])
        ->where(function ($query) {
            $query->where('buyer_id', auth()->id())
                ->orWhere('seller_id', auth()->id());
        })
        ->orderBy('updated_at', 'desc')
        ->get();

        return view('chat.index', compact('conversations'));
    }

    // Memulai percakapan dengan penjual
    public function mulai($barangId)
    {
        $barang = Barang::findOrFail($barangId);

        // Memastikan barang memiliki penjual
        if (!$barang->user_id) {
            return back()->with('error', 'Informasi penjual belum tersedia.');
        }

        // Mencegah penjual menghubungi dirinya sendiri
        if ((int) $barang->user_id === (int) auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menghubungi diri sendiri.');
        }

        // Membuat percakapan atau menggunakan percakapan yang sudah ada
        $conversation = Conversation::firstOrCreate(
            [
                'barang_id' => $barang->id,
                'buyer_id' => auth()->id(),
            ],
            [
                'seller_id' => $barang->user_id,
            ]
        );

        return redirect()->route('chat.show', $conversation->id);
    }

    // Menampilkan ruang percakapan
   
    public function show($conversationId)
{
    $conversation = Conversation::with([
        'barang',
        'buyer',
        'seller',
        'messages' => function ($query) {
            $query->with('sender')
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc');
        }
    ])
    ->where('id', $conversationId)
    ->where(function ($query) {
        $query->where('buyer_id', auth()->id())
            ->orWhere('seller_id', auth()->id());
    })
    ->firstOrFail();

    return view('chat.show', compact('conversation'));
}

    // Mengirim pesan
    public function kirim(Request $request, $conversationId)
    {
        $conversation = Conversation::where('id', $conversationId)
            ->where(function ($query) {
                $query->where('buyer_id', auth()->id())
                    ->orWhere('seller_id', auth()->id());
            })
            ->firstOrFail();

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        // Memperbarui waktu aktivitas percakapan
        $conversation->touch();

        return redirect()->route('chat.show', $conversation->id);
    }
}

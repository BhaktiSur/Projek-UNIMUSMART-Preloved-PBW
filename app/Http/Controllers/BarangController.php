<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function beranda()
    {
        $products = Barang::where('status', 'tersedia')
            ->latest()
            ->take(4)
            ->get();

        return view('index', compact('products'));
    }

    public function katalog()
    {
        $products = Barang::where('status', 'tersedia')
            ->latest()
            ->get();

        return view('katalog', compact('products'));
    }

    // MENYIMPAN BARANG
    public function store(Request $request)
    {
        // Validasi data formulir
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:Elektronik,Buku,Pakaian,Aksesori,Lainnya',
            'harga' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baru,Bekas - Sangat Baik,Bekas - Baik,Bekas - Cukup',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'lokasi' => 'required|string|max:255',
        ]);

        // Upload gambar jika tersedia
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('barangs', 'public');
        }

        // Menentukan pemilik barang berdasarkan akun login
        $validated['user_id'] = auth()->id();

        // Menyimpan barang ke database
        Barang::create($validated);

        return redirect()
            ->route('barang.katalog')
            ->with('success', 'Barang berhasil diunggah!');
    }

    public function detail($id)
    {
        $product = Barang::findOrFail($id);

        $related = Barang::where('kategori', $product->kategori)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('detailbarang', compact('product', 'related'));
    }
}

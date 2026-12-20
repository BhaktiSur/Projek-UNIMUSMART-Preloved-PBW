<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;

Route::redirect('/', '/index');

Route::get('/index', [BarangController::class, 'beranda']);

// REGISTER
Route::view('/register', 'register')->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// LOGIN
Route::view('/login', 'login')->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

// KATALOG DAN DETAIL BARANG
Route::get('/katalog', [BarangController::class, 'katalog'])
    ->name('barang.katalog');

Route::get('/detailbarang/{id}', [BarangController::class, 'detail'])
    ->name('barang.detail');

// DASHBOARD PENJUAL
Route::middleware(['auth', 'role:penjual'])->group(function () {

    Route::get('/dashboard-penjual', [BarangController::class, 'dashboardPenjual'])
        ->name('penjual.dashboard');

    Route::view('/jual', 'jual')
        ->name('barang.create');

    Route::post('/jual', [BarangController::class, 'store'])
        ->name('barang.store');

    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])
        ->name('barang.edit');

    Route::put('/barang/{id}', [BarangController::class, 'update'])
        ->name('barang.update');

    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])
        ->name('barang.destroy');
});

// DASHBOARD PEMBELI
Route::middleware(['auth', 'role:pembeli'])->group(function () {

    Route::view('/dashboard-pembeli', 'dashboard-pembeli')
        ->name('pembeli.dashboard');
});

// CHAT, LOGOUT, DAN PERGANTIAN MODE
Route::middleware('auth')->group(function () {

    Route::post('/switch-role', [AuthController::class, 'switchRole'])
        ->name('role.switch');

    Route::get('/chat', [ChatController::class, 'index'])
        ->name('chat.index');

    Route::post('/chat/barang/{barangId}', [ChatController::class, 'mulai'])
        ->name('chat.start');

    Route::get('/chat/{conversationId}', [ChatController::class, 'show'])
        ->name('chat.show');

    Route::post('/chat/{conversationId}/pesan', [ChatController::class, 'kirim'])
        ->name('chat.send');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});

// MENU LAINNYA
Route::middleware('auth')->group(function () {

    Route::view('/profil', 'profil')->name('profil');

    Route::view('/transaksi', 'transaksi')->name('transaksi');

    Route::view('/bantuan', 'bantuan')->name('bantuan');
});

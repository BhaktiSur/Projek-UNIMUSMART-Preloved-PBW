<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi barang milik penjual
    public function barang()
    {
        return $this->hasMany(Barang::class);
    }

    // Relasi chat sebagai pembeli
    public function pembelianChat()
    {
        return $this->hasMany(Conversation::class, 'buyer_id');
    }

    // Relasi chat sebagai penjual
    public function penjualanChat()
    {
        return $this->hasMany(Conversation::class, 'seller_id');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // REGISTER
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:pembeli,penjual',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];
        $user->password = Hash::make($validated['password']);

        $user->save();

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan login menggunakan akun kamu.');
    }

    // LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            $user = Auth::user();

            return $this->redirectDashboard($user)
                ->with('success', 'Berhasil login!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi yang kamu masukkan salah.',
            ])
            ->onlyInput('email');
    }

    // REDIRECT SESUAI ROLE
    private function redirectDashboard(User $user)
    {
        if ($user->role === 'penjual') {
            return redirect()->route('penjual.dashboard');
        }

        return redirect()->route('pembeli.dashboard');
    }

    // LOGOUT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/index')
            ->with('success', 'Kamu berhasil logout.');
    }
}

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
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = new User();

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = 'pembeli';
        $user->password = Hash::make($validated['password']);

        $user->save();

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan login menggunakan akun kamu.');
    }

    // LOGIN
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'active_role' => 'required|in:pembeli,penjual',
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $request->session()->put(
                'active_role',
                $validated['active_role']
            );

            return $this->redirectDashboard($validated['active_role'])
                ->with('success', 'Berhasil login!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi yang kamu masukkan salah.',
            ])
            ->withInput($request->only('email', 'active_role'));
    }

    // BERGANTI MODE PEMBELI/PENJUAL
    public function switchRole(Request $request)
    {
        $validated = $request->validate([
            'role' => 'required|in:pembeli,penjual',
        ]);

        $request->session()->put('active_role', $validated['role']);

        return $this->redirectDashboard($validated['role'])
            ->with('success', 'Berhasil berganti mode!');
    }

    // REDIRECT SESUAI MODE AKTIF
    private function redirectDashboard(string $role)
    {
        if ($role === 'penjual') {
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

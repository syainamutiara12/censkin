<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {

    // ── Tampilkan form login ───────────────────────
    public function showLogin() {
        return view('auth.login');
    }

    // ── Proses login ──────────────────────────────
    public function login(Request $request) {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/pembeli/home');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    // ── Tampilkan form register ────────────────────
    public function showRegister() {
        return view('auth.register');
    }

    // ── Proses register ───────────────────────────
    public function register(Request $request) {
        $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:users',
            'password'       => 'required|min:6|confirmed',
            'nomor_telepon'  => 'nullable|string|max:15',
            'alamat'         => 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'pembeli',
        ]);

        // Otomatis buat data pelanggan
        Pelanggan::create([
            'user_id'        => $user->id,
            'nama_pelanggan' => $request->name,
            'alamat'         => $request->alamat,
            'nomor_telepon'  => $request->nomor_telepon,
        ]);

        Auth::login($user);

        return redirect('/pembeli/home')->with('success', 'Registrasi berhasil! Selamat datang di CENSKIN.');
    }

    // ── Logout ────────────────────────────────────
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
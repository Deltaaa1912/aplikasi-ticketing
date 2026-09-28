<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses otentikasi login pengguna
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Pelapor publik (role = user) dilarang masuk ke web admin
            if ($user->role === 'user') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akses Ditolak! Akun Pelapor Publik tidak memiliki akses masuk ke sistem admin.');
            }

            // Cek status keaktifan akun user
            if (!$user->status_aktif) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akun Anda saat ini dalam status NON-AKTIF. Silakan hubungi Administrator.');
            }

            // Perbarui timestamps last_login_at dan status online
            $user->update([
                'last_login_at' => Carbon::now(),
                'is_online' => true,
            ]);

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'))
                ->with('success', "Selamat datang kembali, {$user->nama}!");
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password yang Anda masukkan salah.');
    }

    /**
     * Proses logout pengguna
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->update(['is_online' => false]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar (logout) dari sistem.');
    }
}

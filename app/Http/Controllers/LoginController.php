<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * ===============================================
     * ADMIN LOGIN (Backend)
     * ===============================================
     */

    public function loginBackend()
    {
        return view('backend.v_login.login', [
            'judul' => 'Admin Login',
        ]);
    }

    public function authenticateBackend(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check: User harus role='1' (admin)
            if ($user->role !== '1') {
                Auth::logout();
                return back()->with('error', '❌ Akses ditolak. Hanya admin yang bisa login di sini.');
            }

            // Check: User harus status=1 (aktif)
            if ($user->status != 1) {
                Auth::logout();
                return back()->with('error', '❌ Akun Anda belum diaktifkan oleh superadmin.');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('backend.beranda'))->with('success', '✓ Selamat datang, ' . $user->nama . '!');
        }

        return back()->withInput($request->only('email'))
                     ->with('error', '❌ Email atau password salah.');
    }

    public function logoutBackend()
    {
        $user = Auth::user();
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect(route('backend.login'))->with('success', '✓ Anda telah logout.');
    }

    /**
     * ===============================================
     * CUSTOMER LOGIN (Frontend) - OPSIONAL
     * Catatan: Customer bisa checkout tanpa login
     * ===============================================
     */

    public function loginFrontend()
    {
        return view('auth.login');
    }

    public function authenticateFrontend(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check: User harus role='0' (customer) atau '2' (superadmin)
            if (!in_array($user->role, ['0', '2'])) {
                Auth::logout();
                return back()->with('error', '❌ Hanya customer yang bisa login di sini.');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success', '✓ Selamat datang kembali, ' . $user->nama . '!');
        }

        return back()->withInput($request->only('email'))
                     ->with('error', '❌ Email atau password salah.');
    }

    public function logoutFrontend()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect(route('home'))->with('success', '✓ Anda telah logout.');
    }
}


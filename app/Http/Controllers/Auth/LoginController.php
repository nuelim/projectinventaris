<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman formulir login.
     */
    public function showLoginForm()
    {
        // Jika pengguna sudah login, langsung arahkan ke dashboard
        if (Session::has('user_logged_in')) {
            return redirect('/');
        }
        
        // Jika belum, tampilkan view login
        return view('auth.login');
    }

    /**
     * Menangani permintaan login (POST) dari formulir.
     */
    public function login(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        // 2. Periksa kredensial yang di-hardcode
        if ($email === 'superadmin@gmail.com' && $password === '123') {
            
            // 3. Jika berhasil, buat session untuk menandai pengguna sudah login
            $request->session()->regenerate(); // Mencegah session fixation
            Session::put('user_logged_in', true);
            Session::put('user_email', $email);

            // 4. Arahkan ke halaman utama (dashboard)
            return redirect()->intended('/');
        }

        // 5. Jika gagal, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email'); // Mengembalikan input email sebelumnya
    }

    /**
     * Menangani permintaan logout.
     */
    public function logout(Request $request)
    {
        // Hapus semua data session
        Session::flush();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman login
        return redirect('/login');
    }
}
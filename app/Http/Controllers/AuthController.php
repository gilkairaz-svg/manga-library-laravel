<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Padanan login.php, register.php, dan logout.php.
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login', ['pesan' => '']);
    }

    public function login(Request $request)
    {
        $username = $this->teks($request, 'username');
        $password = $request->input('password');
        $password = is_string($password) ? $password : '';

        if (Auth::attempt(['username' => $username, 'password' => $password])) {
            $request->session()->regenerate(); // = session_regenerate_id(true)

            return redirect()->route('dashboard');
        }

        return view('auth.login', ['pesan' => 'Username atau password salah.']);
    }

    public function showRegister()
    {
        return $this->tampilRegister('', 'danger');
    }

    public function register(Request $request)
    {
        $pesan = '';
        $jenisPesan = 'danger';

        $username = $this->teks($request, 'username');
        $password = $request->input('password');
        $password = is_string($password) ? $password : '';
        $konfirmasi = $request->input('konfirmasi');
        $konfirmasi = is_string($konfirmasi) ? $konfirmasi : '';

        if ($username === '' || $password === '') {
            $pesan = 'Semua kolom wajib diisi.';
        } elseif (strlen($username) < 3) {
            $pesan = 'Username minimal 3 karakter.';
        } elseif (strlen($password) < 6) {
            $pesan = 'Password minimal 6 karakter.';
        } elseif ($password !== $konfirmasi) {
            $pesan = 'Konfirmasi password tidak sama.';
        } elseif (Admin::where('username', $username)->exists()) {
            $pesan = 'Username sudah digunakan.';
        } else {
            try {
                Admin::create([
                    'username' => $username,
                    'password' => Hash::make($password),
                ]);
                $pesan = 'Registrasi berhasil. Silakan login menggunakan akun baru.';
                $jenisPesan = 'success';
            } catch (QueryException $e) {
                $pesan = 'Registrasi gagal disimpan.';
            }
        }

        return $this->tampilRegister($pesan, $jenisPesan);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Halaman registrasi punya dua tampilan seperti aslinya: di dalam layout admin (sudah login) atau halaman mandiri.
    private function tampilRegister(string $pesan, string $jenisPesan)
    {
        $view = Auth::check() ? 'auth.register-admin' : 'auth.register';

        return view($view, ['pesan' => $pesan, 'jenisPesan' => $jenisPesan]);
    }

    private function teks(Request $request, string $kolom): string
    {
        $nilai = $request->input($kolom);

        return is_string($nilai) ? trim($nilai) : '';
    }
}

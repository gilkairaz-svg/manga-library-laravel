<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Autentikasi khusus pengguna (guard 'user', tabel 'users').
 * Terpisah sepenuhnya dari AuthController milik admin.
 */
class UserAuthController extends Controller
{
    public function showLogin()
    {
        return view('user.auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'username' => is_string($request->input('username')) ? trim($request->input('username')) : '',
        ]);

        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::guard('user')->attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::guard('user')->user();

            return redirect()->route('user.home')
                ->with('flash', ['jenis' => 'success', 'pesan' => 'Selamat datang, ' . $user->name . '!']);
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['login' => 'Username atau password tidak sesuai.']);
    }

    public function showRegister()
    {
        return view('user.auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : '',
            'username' => is_string($request->input('username')) ? trim($request->input('username')) : '',
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-zA-Z0-9_.-]+$/', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal 2 karakter.',
            'name.max' => 'Nama lengkap maksimal 100 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.min' => 'Username minimal 3 karakter.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.',
            'username.unique' => 'Username sudah digunakan, silakan pilih yang lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        try {
            User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
            ]);

            return redirect()->route('user.login')
                ->with('flash', ['jenis' => 'success', 'pesan' => 'Registrasi berhasil! Silakan login menggunakan akun baru Anda.']);
        } catch (QueryException $e) {
            return back()
                ->withInput($request->only('name', 'username'))
                ->withErrors(['register' => 'Registrasi gagal disimpan. Silakan coba lagi.']);
        }
    }

    public function logout(Request $request)
    {
        Auth::guard('user')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('user.home')
            ->with('flash', ['jenis' => 'success', 'pesan' => 'Anda telah berhasil logout.']);
    }
}

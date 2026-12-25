<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials + ['aktif' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        $user = User::where('email', $credentials['email'])->first();
        $pesan = $user && ! $user->aktif && Auth::validate($credentials)
            ? 'Akun Anda telah dinonaktifkan. Hubungi admin untuk mengaktifkannya kembali.'
            : 'Email atau password salah.';

        return back()
            ->withErrors(['email' => $pesan])
            ->onlyInput('email');
    }

    public function akun()
    {
        return view('akun.index', ['user' => auth()->user()->load('kelas')]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // tampilkan form masuk
    public function formMasuk()
    {
        return view('masuk');
    }

    // proses login
    public function masuk(Request $request)
    {
        $data = $request->validate([
            'no_wa'    => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();

            return redirect()->route('beranda');
        }

        return back()->with('error', 'Nomor WhatsApp atau password salah.')->withInput();
    }

    // tampilkan form daftar
    public function formDaftar()
    {
        return view('daftar');
    }

    // proses register
    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|max:100',
            'no_wa'            => 'required|numeric|unique:users,no_wa',
            'password'         => 'required|min:6',
            'password_confirm' => 'required|same:password',
        ]);

        $user = User::create($data);

        Auth::login($user);

        return redirect()->route('beranda')->with('sukses', 'Daftar berhasil, selamat datang ' . $user->name . '!');
    }

    // logout
    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}

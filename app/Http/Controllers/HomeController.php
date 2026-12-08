<?php

namespace App\Http\Controllers;

use App\Models\Hewan;

class HomeController extends Controller
{
    // halaman beranda
    public function index()
    {
        $hewanTerbaru = Hewan::latest()->take(6)->get();

        return view('beranda', compact('hewanTerbaru'));
    }

    // halaman tentang kami
    public function tentang()
    {
        return view('tentang');
    }
}

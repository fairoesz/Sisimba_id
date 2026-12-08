<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use Illuminate\Http\Request;

// controller untuk halaman katalog (bagian publik)
class HewanController extends Controller
{
    // daftar hewan + search, filter, pagination (materi 12)
    public function index(Request $request)
    {
        $hewan = Hewan::query();

        // search berdasarkan nama
        if ($request->filled('cari')) {
            $hewan->where('nama', 'like', '%' . $request->cari . '%');
        }

        // filter berdasarkan jenis
        if ($request->filled('jenis')) {
            $hewan->where('jenis', $request->jenis);
        }

        $hewan = $hewan->latest()->paginate(6)->withQueryString();

        return view('katalog', compact('hewan'));
    }

    // detail satu hewan
    public function show(Hewan $hewan)
    {
        return view('detail-hewan', compact('hewan'));
    }
}

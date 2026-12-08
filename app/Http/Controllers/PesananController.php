<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananController extends Controller
{
    // form pesan hewan
    public function form(Hewan $hewan)
    {
        return view('pesan', compact('hewan'));
    }

    // simpan pesanan dari form
    public function simpan(Request $request, Hewan $hewan)
    {
        $data = $request->validate([
            'nama_pemesan' => 'required|max:100',
            'no_wa'        => 'required|numeric',
            'alamat'       => 'required',
            'catatan'      => 'nullable',
        ]);

        $data['hewan_id'] = $hewan->id;
        $data['user_id']  = Auth::id(); // null kalau belum login

        Pesanan::create($data);

        return redirect()->route('katalog')
            ->with('sukses', 'Pesanan berhasil dikirim! Kami akan menghubungi kamu lewat WhatsApp.');
    }
}

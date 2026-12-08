<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

// admin kelola pesanan: lihat, ubah status, hapus
class PesananController extends Controller
{
    // daftar pesanan
    public function index()
    {
        $pesanan = Pesanan::with('hewan')->latest()->paginate(10);

        return view('admin.pesanan', compact('pesanan'));
    }

    // form ubah pesanan
    public function edit(Pesanan $pesanan)
    {
        return view('admin.pesanan.edit', compact('pesanan'));
    }

    // proses ubah pesanan
    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'nama_pemesan' => 'required|max:100',
            'no_wa'        => 'required|numeric',
            'alamat'       => 'required',
            'catatan'      => 'nullable',
            'status'       => 'required|in:menunggu,diproses,selesai',
        ]);

        $pesanan->update($data);

        return redirect()->route('admin.pesanan.index')
            ->with('sukses', 'Pesanan berhasil diubah.');
    }

    // hapus pesanan
    public function destroy(Pesanan $pesanan)
    {
        $pesanan->delete();

        return redirect()->route('admin.pesanan.index')
            ->with('sukses', 'Pesanan berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hewan;
use Illuminate\Http\Request;

// CRUD hewan — 7 method dari Route::resource() (materi 11)
class HewanController extends Controller
{
    // 1. index — daftar hewan
    public function index()
    {
        $hewan = Hewan::latest()->paginate(10);

        return view('admin.hewan.index', compact('hewan'));
    }

    // 2. create — form tambah
    public function create()
    {
        return view('admin.hewan.create');
    }

    // 3. store — simpan dari form tambah
    public function store(Request $request)
    {
        $data = $request->validate([
            'jenis'    => 'required|in:kambing,domba,sapi',
            'nama'     => 'required|max:100',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|numeric|min:0',
            'deskripsi'=> 'nullable',
            'foto'     => 'nullable|image|max:2048', // maksimal 2MB
        ]);

        // simpan foto kalau ada
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('img'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        Hewan::create($data);

        return redirect()->route('admin.hewan.index')
            ->with('sukses', 'Hewan baru berhasil ditambahkan.');
    }

    // 4. show — detail (langsung diarahkan ke halaman edit)
    public function show(Hewan $hewan)
    {
        return redirect()->route('admin.hewan.edit', $hewan);
    }

    // 5. edit — form ubah
    public function edit(Hewan $hewan)
    {
        return view('admin.hewan.edit', compact('hewan'));
    }

    // 6. update — proses ubah
    public function update(Request $request, Hewan $hewan)
    {
        $data = $request->validate([
            'jenis'    => 'required|in:kambing,domba,sapi',
            'nama'     => 'required|max:100',
            'harga'    => 'required|numeric|min:0',
            'stok'     => 'required|numeric|min:0',
            'deskripsi'=> 'nullable',
            'foto'     => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = time() . '-' . $file->getClientOriginalName();
            $file->move(public_path('img'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $hewan->update($data);

        return redirect()->route('admin.hewan.index')
            ->with('sukses', 'Data hewan berhasil diubah.');
    }

    // 7. destroy — hapus
    public function destroy(Hewan $hewan)
    {
        $hewan->delete();

        return redirect()->route('admin.hewan.index')
            ->with('sukses', 'Hewan berhasil dihapus.');
    }
}

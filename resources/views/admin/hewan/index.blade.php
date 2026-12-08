@extends('layouts.app')
@section('judul', 'Admin - Data Hewan')

@section('konten')

    <div class="section">
        <div class="container">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:20px;">
                <div>
                    <h2>Data Hewan</h2>
                    <p class="sub">Kelola hewan yang dijual di Sisimba.id</p>
                </div>
                <div style="display:flex; gap:8px;">
                    <a href="{{ route('admin.pesanan.index') }}" class="btn-abu btn btn-kecil">Data Pesanan</a>
                    <a href="{{ route('admin.hewan.create') }}" class="btn-hijau btn btn-kecil">+ Tambah Hewan</a>
                </div>
            </div>

            <div class="kartu tabel-box" style="border-radius:12px;">
                <table>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                    @forelse ($hewan as $item)
                        <tr>
                            <td>
                                <img src="{{ $item->foto && file_exists(public_path('img/' . $item->foto)) ? asset('img/' . $item->foto) : asset('img/' . $item->jenis . '.svg') }}" alt="{{ $item->nama }}">
                            </td>
                            <td>{{ $item->nama }}</td>
                            <td><span class="badge {{ $item->jenis }}">{{ $item->jenis }}</span></td>
                            <td>{{ $item->hargaRp() }}</td>
                            <td>{{ $item->stok }}</td>
                            <td>
                                <div class="baris-aksi">
                                    <a href="{{ route('admin.hewan.edit', $item) }}" class="btn-hijau btn btn-kecil">Edit</a>
                                    <form method="POST" action="{{ route('admin.hewan.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin mau hapus {{ $item->nama }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-merah btn btn-kecil">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada hewan.</td></tr>
                    @endforelse
                </table>
            </div>

            <div class="pagination">{{ $hewan->links() }}</div>
        </div>
    </div>

@endsection

@extends('layouts.app')
@section('judul', 'Admin - Data Pesanan')

@section('konten')

    <div class="section">
        <div class="container">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:20px;">
                <div>
                    <h2>Data Pesanan</h2>
                    <p class="sub">Pesanan yang masuk dari pembeli</p>
                </div>
                <a href="{{ route('admin.hewan.index') }}" class="btn-abu btn btn-kecil">&larr; Data Hewan</a>
            </div>

            <div class="kartu tabel-box" style="border-radius:12px;">
                <table>
                    <tr>
                        <th>No</th>
                        <th>Nama Pemesan</th>
                        <th>No WA</th>
                        <th>Hewan</th>
                        <th>Alamat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                    @forelse ($pesanan as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_pemesan }}</td>
                            <td>{{ $item->no_wa }}</td>
                            <td>{{ $item->hewan->nama }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td><span class="badge {{ $item->status }}">{{ $item->status }}</span></td>
                            <td>
                                <div class="baris-aksi">
                                    <a href="{{ route('admin.pesanan.edit', $item) }}" class="btn-hijau btn btn-kecil">Edit</a>
                                    <form method="POST" action="{{ route('admin.pesanan.destroy', $item) }}"
                                          onsubmit="return confirm('Yakin mau hapus pesanan {{ $item->nama_pemesan }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-merah btn btn-kecil">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Belum ada pesanan.</td></tr>
                    @endforelse
                </table>
            </div>

            <div class="pagination">{{ $pesanan->links() }}</div>
        </div>
    </div>

@endsection

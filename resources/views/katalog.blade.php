@extends('layouts.app')
@section('judul', 'Katalog Hewan')

@section('konten')

    <div class="section">
        <div class="container">
            <h2>Katalog Hewan</h2>
            <p class="sub">Cari dan pilih hewan kurban yang kamu butuhkan.</p>

            <!-- form search & filter -->
            <form method="GET" action="{{ route('katalog') }}" class="katalog-cari">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama hewan...">
                <select name="jenis">
                    <option value="">Semua Jenis</option>
                    <option value="kambing" {{ request('jenis') == 'kambing' ? 'selected' : '' }}>Kambing</option>
                    <option value="domba" {{ request('jenis') == 'domba' ? 'selected' : '' }}>Domba</option>
                    <option value="sapi" {{ request('jenis') == 'sapi' ? 'selected' : '' }}>Sapi</option>
                </select>
                <button type="submit" class="btn-hijau btn btn-kecil">Cari</button>
            </form>

            <!-- daftar hewan -->
            <div class="grid">
                @forelse ($hewan as $item)
                    <div class="kartu">
 {{-- cek file fotonya beneran ada biar gak gambar rusak --}}
                        <img src="{{ $item->foto && file_exists(public_path('img/' . $item->foto)) ? asset('img/' . $item->foto) : asset('img/' . $item->jenis . '.svg') }}" alt="{{ $item->nama }}">
                        <div class="kartu-body">
                            <span class="jenis-label">{{ $item->jenis }}</span>
                            <h3>{{ $item->nama }}</h3>
                            <p class="harga">{{ $item->hargaRp() }}</p>
                            <p class="sub" style="font-size:13px;">Stok: {{ $item->stok }}</p>
                        </div>
                        <div class="kartu-footer">
                            <a href="{{ route('katalog.show', $item) }}" class="btn-hijau btn btn-kecil">Detail</a>
                        </div>
                    </div>
                @empty
                    <p>Hewan tidak ditemukan.</p>
                @endforelse
            </div>

            <!-- pagination -->
            <div class="pagination">
                {{ $hewan->links() }}
            </div>
        </div>
    </div>

@endsection

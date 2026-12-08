@extends('layouts.app')
@section('judul', 'Beranda')

@section('konten')

    <!-- hero -->
    <div class="hero">
        <div class="container">
            <h1>Berani Melangkah<br>Bersama</h1>
            <p>Temukan hewan kurban berkualitas melalui Sisimba.id. Kami menyediakan pilihan kambing, sapi, dan domba untuk kebutuhan kurban Anda.</p>
            <a href="{{ route('katalog') }}" class="btn">Lihat Katalog</a>
        </div>
    </div>

    <!-- pilihan kategori -->
    <div class="section">
        <div class="container">
            <h2>Pilihan Hewan Kurban</h2>
            <p class="sub">Pilih jenis hewan kurban yang sesuai dengan kebutuhan Anda.</p>
            <div class="grid kategori">
                @foreach(['kambing', 'domba', 'sapi'] as $jenis)
                    @php
                        $termurah = \App\Models\Hewan::where('jenis', $jenis)->min('harga');
                    @endphp
                    <a href="{{ route('katalog', ['jenis' => $jenis]) }}" class="kartu">
                        <img src="{{ asset('img/' . $jenis . '.svg') }}" alt="{{ ucfirst($jenis) }}">
                        <div class="kartu-body">
                            <h3 style="text-transform:capitalize;">{{ $jenis }}</h3>
                            <p class="sub" style="margin-bottom:2px;">Mulai dari</p>
                            <p class="harga">Rp {{ number_format($termurah, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- hewan terbaru -->
    <div class="section" style="background:#f8fafc;">
        <div class="container">
            <h2>Hewan Terbaru</h2>
            <p class="sub">Beberapa pilihan hewan kurban yang tersedia saat ini.</p>
            <div class="grid">
                @forelse ($hewanTerbaru as $item)
                    <div class="kartu">
                        <img src="{{ $item->foto && file_exists(public_path('img/' . $item->foto)) ? asset('img/' . $item->foto) : asset('img/' . $item->jenis . '.svg') }}" alt="{{ $item->nama }}">
                        <div class="kartu-body">
                            <span class="jenis-label">{{ $item->jenis }}</span>
                            <h3>{{ $item->nama }}</h3>
                            <p class="harga">{{ $item->hargaRp() }}</p>
                        </div>
                        <div class="kartu-footer">
                            <a href="{{ route('katalog.show', $item) }}" class="btn-hijau btn btn-kecil">Lihat Detail</a>
                        </div>
                    </div>
                @empty
                    <p>Belum ada hewan yang dijual.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- banner whatsapp -->
    <div class="section">
        <div class="container">
            <div class="banner-wa">
                <div>
                    <h3>Butuh Informasi Lebih Lanjut?</h3>
                    <p>Hubungi kami melalui WhatsApp untuk konsultasi.</p>
                </div>
                <a href="https://wa.me/6281315817098" class="btn" target="_blank">Konsultasi WhatsApp</a>
            </div>
        </div>
    </div>

@endsection

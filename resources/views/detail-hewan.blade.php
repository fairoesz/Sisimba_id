@extends('layouts.app')
@section('judul', $hewan->nama)

@section('konten')

    <div class="section">
        <div class="container">

            <p style="margin-bottom:16px; font-size:14px;">
                <a href="{{ route('katalog') }}">&larr; Kembali ke Katalog</a>
            </p>

            <div class="dua-kolom">
                <!-- foto -->
                <div class="kartu" style="height:fit-content;">
                    {{-- cek file fotonya beneran ada biar gak gambar rusak --}}
                    <img src="{{ $hewan->foto && file_exists(public_path('img/' . $hewan->foto)) ? asset('img/' . $hewan->foto) : asset('img/' . $hewan->jenis . '.svg') }}"
                         alt="{{ $hewan->nama }}" style="height:300px;">
                </div>

                <!-- info -->
                <div class="kartu" style="padding:24px; height:fit-content;">
                    <span class="jenis-label">{{ $hewan->jenis }}</span>
                    <h2 style="margin-bottom:8px;">{{ $hewan->nama }}</h2>
                    <p class="harga" style="font-size:24px;">{{ $hewan->hargaRp() }}</p>
                    <p style="color:#666; margin:12px 0;">Stok tersedia: <strong>{{ $hewan->stok }}</strong></p>
                    <p style="margin-bottom:20px;">{{ $hewan->deskripsi ?? 'Belum ada deskripsi.' }}</p>

                    <a href="{{ route('pesan.form', $hewan) }}" class="btn-hijau btn">Pesan Hewan Ini</a>
                </div>
            </div>
        </div>
    </div>

@endsection

@extends('layouts.app')
@section('judul', 'Pesan ' . $hewan->nama)

@section('konten')

    <div class="form-box" style="max-width:560px;">
        <h2>Form Pemesanan</h2>
        <p class="sub">
            Kamu memesan <strong>{{ $hewan->nama }}</strong> ({{ $hewan->hargaRp() }}).
            Isi data di bawah, nanti kami hubungi lewat WhatsApp.
        </p>

        <form method="POST" action="{{ route('pesan.simpan', $hewan) }}">
            @csrf
            <div class="form-group">
                <label>Nama Pemesan</label>
                <input type="text" name="nama_pemesan" value="{{ old('nama_pemesan', auth()->user()->name ?? '') }}">
                @error('nama_pemesan') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp</label>
                <input type="text" name="no_wa" value="{{ old('no_wa', auth()->user()->no_wa ?? '') }}" placeholder="08xxxxxxxxxx">
                @error('no_wa') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Alamat Pengiriman</label>
                <textarea name="alamat" rows="3" placeholder="Tulis alamat lengkap...">{{ old('alamat') }}</textarea>
                @error('alamat') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Catatan (opsional)</label>
                <textarea name="catatan" rows="2" placeholder="Catatan tambahan...">{{ old('catatan') }}</textarea>
                @error('catatan') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-hijau btn" style="width:100%;">Kirim Pesanan</button>
        </form>
    </div>

@endsection

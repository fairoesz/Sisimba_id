@extends('layouts.app')
@section('judul', 'Masuk')

@section('konten')

    <div class="form-box">
        <div style="text-align:center; margin-bottom:20px;">
            <div class="logo-icon" style="margin:0 auto 8px;">S</div>
            <h2>Selamat Datang Kembali</h2>
            <p class="sub" style="margin-bottom:0;">Masuk dengan akun Sisimba.id kamu ya!</p>
        </div>

        <form method="POST" action="{{ route('masuk.proses') }}">
            @csrf
            <div class="form-group">
                <label>Nomor WhatsApp</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}" placeholder="08xxxxxxxxxx">
                @error('no_wa') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan Password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-hijau btn" style="width:100%;">Masuk</button>
        </form>

        <p class="form-link">Belum punya akun? <a href="{{ route('daftar') }}">Daftar di sini</a></p>
    </div>

@endsection

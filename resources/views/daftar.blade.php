@extends('layouts.app')
@section('judul', 'Daftar Akun')

@section('konten')

    <div class="form-box">
        <div style="text-align:center; margin-bottom:20px;">
            <div class="logo-icon" style="margin:0 auto 8px;">S</div>
            <h2>Daftar Akun</h2>
            <p class="sub" style="margin-bottom:0;">
                Sekarang Sisimba.id sudah pakai sistem website. Jadi pastikan buat akun
                dulu biar bisa pesan secara sistematis ya!
            </p>
        </div>

        <form method="POST" action="{{ route('daftar.proses') }}">
            @csrf
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan Nama (Harus lengkap)">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}" placeholder="Masukkan Nomor HP (08xxxxxxxxxx)">
                @error('no_wa') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan Password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirm" placeholder="Masukkan Konfirmasi Password">
                @error('password_confirm') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-hijau btn" style="width:100%;">Daftar</button>
        </form>

        <p class="form-link">Sudah punya akun? <a href="{{ route('masuk') }}">Masuk di sini</a></p>
    </div>

@endsection

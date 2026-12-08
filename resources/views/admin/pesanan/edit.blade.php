@extends('layouts.app')
@section('judul', 'Ubah Pesanan')

@section('konten')

    <div class="form-box" style="max-width:560px;">
        <h2>Ubah Pesanan</h2>
        <p class="sub">
            Pesanan atas <strong>{{ $pesanan->hewan->nama }}</strong>
            ({{ $pesanan->hewan->hargaRp() }})
        </p>

        <form method="POST" action="{{ route('admin.pesanan.update', $pesanan) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Pemesan</label>
                <input type="text" name="nama_pemesan" value="{{ old('nama_pemesan', $pesanan->nama_pemesan) }}">
                @error('nama_pemesan') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nomor WhatsApp</label>
                <input type="text" name="no_wa" value="{{ old('no_wa', $pesanan->no_wa) }}">
                @error('no_wa') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Alamat Pengiriman</label>
                <textarea name="alamat" rows="3">{{ old('alamat', $pesanan->alamat) }}</textarea>
                @error('alamat') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Catatan</label>
                <textarea name="catatan" rows="2">{{ old('catatan', $pesanan->catatan) }}</textarea>
                @error('catatan') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Status Pesanan</label>
                <select name="status">
                    <option value="menunggu" {{ $pesanan->status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ $pesanan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai"  {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-hijau btn" style="width:100%;">Simpan</button>
            <a href="{{ route('admin.pesanan.index') }}" class="btn-abu btn" style="width:100%; text-align:center; margin-top:8px;">Batal</a>
        </form>
    </div>

@endsection

{{-- form dipakai bersama untuk create & edit biar gak dobel tulis --}}
@extends('layouts.app')
@section('judul', $judul)

@section('konten')

    <div class="form-box" style="max-width:560px;">
        <h2>{{ $judul }}</h2>
        <p class="sub">Isi data hewan kurban di bawah ini.</p>

        {{-- kalau edit pakai @method('PUT'), kalau create cukup POST --}}
        <form method="POST"
              action="{{ isset($hewan) ? route('admin.hewan.update', $hewan) : route('admin.hewan.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if(isset($hewan)) @method('PUT') @endif

            <div class="form-group">
                <label>Jenis Hewan</label>
                <select name="jenis">
                    <option value="">-- Pilih Jenis --</option>
                    <option value="kambing" {{ old('jenis', $hewan->jenis ?? '') == 'kambing' ? 'selected' : '' }}>Kambing</option>
                    <option value="domba"   {{ old('jenis', $hewan->jenis ?? '') == 'domba' ? 'selected' : '' }}>Domba</option>
                    <option value="sapi"    {{ old('jenis', $hewan->jenis ?? '') == 'sapi' ? 'selected' : '' }}>Sapi</option>
                </select>
                @error('jenis') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Nama Hewan</label>
                <input type="text" name="nama" value="{{ old('nama', $hewan->nama ?? '') }}" placeholder="Contoh: Kambing Etawa Jantan">
                @error('nama') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga', $hewan->harga ?? '') }}" placeholder="Contoh: 2500000">
                @error('harga') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $hewan->stok ?? '') }}" placeholder="Contoh: 5">
                @error('stok') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi hewan...">{{ old('deskripsi', $hewan->deskripsi ?? '') }}</textarea>
                @error('deskripsi') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Foto (opsional, maksimal 2MB)</label>
                <input type="file" name="foto" accept="image/*">
                @error('foto') <div class="error">{{ $message }}</div> @enderror

                {{-- foto yang sudah tersimpan (mode edit) --}}
                @if(isset($hewan) && $hewan->foto)
                    <img src="{{ asset('img/' . $hewan->foto) }}" style="margin-top:8px; width:140px; height:100px; object-fit:cover; border-radius:10px;">
                @endif

                {{-- preview foto yang baru dipilih --}}
                <img id="preview-foto" style="display:none; margin-top:8px; width:140px; height:100px; object-fit:cover; border-radius:10px;">
            </div>

            <button type="submit" class="btn-hijau btn" style="width:100%;">Simpan</button>
            <a href="{{ route('admin.hewan.index') }}" class="btn-abu btn" style="width:100%; text-align:center; margin-top:8px;">Batal</a>
        </form>

        {{-- script kecil buat preview foto sebelum disimpan --}}
        <script>
            document.querySelector('input[name=foto]').addEventListener('change', function () {
                const file = this.files[0];
                const preview = document.getElementById('preview-foto');

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }
            });
        </script>
    </div>

@endsection

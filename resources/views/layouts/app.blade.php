<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', 'Beranda') - Sisimba.id</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="{{ route('beranda') }}" class="logo">
                <div class="logo-icon">S</div>
                <div class="logo-text">
                    <strong>Sisimba.id</strong>
                    <small>Saudagar Kambing Domba</small>
                </div>
            </a>

            <div class="nav-menu">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a>
                <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog*') ? 'aktif' : '' }}">Katalog Hewan</a>
                <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'aktif' : '' }}">Tentang Kami</a>
            </div>

            <div class="nav-kanan">
                @auth
                    {{-- sudah login --}}
                    <span class="nav-halo">Halo, {{ auth()->user()->name }}</span>
                    @if(auth()->user()->isAdmin())
                        <a class="btn-nav solid" href="{{ route('admin.hewan.index') }}">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('keluar') }}">
                        @csrf
                        <button type="submit" class="btn-nav outline">Keluar</button>
                    </form>
                @else
                    {{-- belum login: tombol masuk & daftar --}}
                    <a class="btn-nav outline" href="{{ route('masuk') }}">Masuk</a>
                    <a class="btn-nav solid" href="{{ route('daftar') }}">Daftar</a>
                @endauth

                {{-- tombol menu (burger) untuk HP --}}
                <button class="nav-burger" onclick="document.querySelector('.navbar').classList.toggle('menu-terbuka')" aria-label="Menu">☰</button>
            </div>
        </div>
    </nav>

    <!-- notifikasi flash -->
    @if(session('sukses'))
        <div class="alert sukses">{{ session('sukses') }}</div>
    @endif
    @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
    @endif

    @yield('konten')

    <!-- footer -->
    <footer class="footer">
        <div class="container">
            &copy; {{ date('Y') }} Sisimba.id — Saudagar Kambing Domba
        </div>
    </footer>

</body>
</html>

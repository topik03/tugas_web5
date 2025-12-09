<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TokoBagus - Belanja Online Terpercaya')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <!-- Header -->
    <header>
        <nav>
            <a href="{{ route('home') }}" class="logo">&#128722; TokoBagus</a>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
                <li><a href="{{ route('kategori') }}" class="{{ request()->routeIs('kategori') ? 'active' : '' }}">Kategori</a></li>
                <li><a href="{{ route('promo') }}" class="{{ request()->routeIs('promo') ? 'active' : '' }}">Promo</a></li>
                <li><a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a></li>
            </ul>
            <div class="nav-icons">
                <a href="#" class="icon-btn">&#128269; Cari</a>
                <a href="{{ route('keranjang') }}" class="icon-btn">
                    &#128722; Keranjang (<span id="cart-count">0</span>)
                </a>
                <a href="{{ route('login') }}" class="icon-btn">&#128100; Login</a>
            </div>
        </nav>
    </header>

    <!-- Content -->
    @yield('content')

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Tentang Kami</h3>
                <p>TokoBagus adalah platform e-commerce terpercaya yang menyediakan berbagai produk berkualitas dengan harga terbaik.</p>
            </div>
            <div class="footer-section">
                <h3>Layanan</h3>
                <ul>
                    <li><a href="#">Bantuan</a></li>
                    <li><a href="#">Pengiriman</a></li>
                    <li><a href="#">Pengembalian</a></li>
                    <li><a href="#">Pembayaran</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <ul>
                    <li>&#128231; info@tokobagus.com</li>
                    <li>&#128241; +62 812-3456-7890</li>
                    <li>&#128205; Malang, Indonesia</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Ikuti Kami</h3>
                <ul>
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Instagram</a></li>
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">YouTube</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 TokoBagus. Semua hak dilindungi.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>

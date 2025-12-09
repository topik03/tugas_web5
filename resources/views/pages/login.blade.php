<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TokoBagus</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/header.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.html" class="logo">&#128722; TokoBagus</a>
            <ul class="nav-links">
                <li><a href="index.html">Beranda</a></li>
                <li><a href="kategori.html">Kategori</a></li>
                <li><a href="promo.html">Promo</a></li>
                <li><a href="tentang.html">Tentang</a></li>
            </ul>
            <div class="nav-icons">
                <a href="#" class="icon-btn">&#128269; Cari</a>
                <a href="keranjang.html" class="icon-btn">&#128722; Keranjang (0)</a>
                <a href="login.html" class="icon-btn">&#128100; Login</a>
            </div>
        </nav>
    </header>

    <div class="login-container">
        <div class="login-box">
            <h2>Masuk ke TokoBagus</h2>
            <form action="" method="POST">
                <div class="form-group">
                    <label>Email atau Nomor Telepon</label>
                    <input type="text" name="username" placeholder="Masukkan email atau nomor telepon" required>
                </div>
                <div class="form-group">
                    <label>Kata Sandi</label>
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required>
                </div>
                <button type="submit" class="login-btn">Masuk</button>
            </form>
            <div class="login-links">
                <a href="#">Lupa kata sandi?</a>
            </div>
            <div class="divider">atau</div>
            <div class="social-login">
                <button class="social-btn"> Google</button>
                <button class="social-btn"> Facebook</button>
            </div>
            <div class="login-links" style="margin-top: 2rem;">
                Belum punya akun? <a href="#">Daftar Sekarang</a>
            </div>
        </div>
    </div>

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
</body>
</html>
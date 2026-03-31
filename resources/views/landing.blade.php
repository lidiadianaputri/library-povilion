<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pavilion Library - Online Library</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      background: #87CEEB;
      color: #1e293b;
      overflow-x: hidden;
    }

    /* ===== CLOUDS ===== */
    .cloud {
      position: absolute;
      background: #fff;
      border-radius: 100px;
      opacity: 0.9;
    }

    .cloud::before,
    .cloud::after {
      content: '';
      position: absolute;
      background: #fff;
      border-radius: 100px;
    }

    .cloud1 {
      width: 120px;
      height: 40px;
      top: 80px;
      left: 10%;
      animation: float 20s infinite;
    }

    .cloud1::before {
      width: 50px;
      height: 50px;
      top: -25px;
      left: 10px;
    }

    .cloud1::after {
      width: 60px;
      height: 40px;
      top: -20px;
      right: 10px;
    }

    .cloud2 {
      width: 150px;
      height: 50px;
      top: 150px;
      right: 15%;
      animation: float 25s infinite;
    }

    .cloud2::before {
      width: 60px;
      height: 60px;
      top: -30px;
      left: 20px;
    }

    .cloud2::after {
      width: 70px;
      height: 50px;
      top: -25px;
      right: 20px;
    }

    .cloud3 {
      width: 100px;
      height: 35px;
      top: 120px;
      right: 5%;
      animation: float 18s infinite;
    }

    .cloud3::before {
      width: 45px;
      height: 45px;
      top: -20px;
      left: 15px;
    }

    .cloud3::after {
      width: 50px;
      height: 35px;
      top: -18px;
      right: 15px;
    }

    @keyframes float {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-20px);
      }
    }

    /* ===== HEADER ===== */
    header {
      background: transparent;
      padding: 20px 8%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      z-index: 100;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 24px;
      font-weight: 700;
      color: #1e3a8a;
    }

    nav {
      display: flex;
      gap: 30px;
      align-items: center;
    }

    nav a {
      color: #1e3a8a;
      text-decoration: none;
      font-weight: 500;
      font-size: 15px;
      transition: 0.3s;
      padding: 8px 16px;
      border-radius: 20px;
    }

    nav a:hover {
      background: rgba(255,255,255,0.5);
    }

    nav a.active {
      background: #1e3a8a;
      color: #fff;
    }

    /* ===== HERO ===== */
    .hero {
      padding: 60px 8% 80px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 60px;
      position: relative;
      z-index: 10;
    }

    .hero-left {
      flex: 1;
      text-align: center;
    }

    .computer-illustration {
      position: relative;
      width: 100%;
      max-width: 500px;
      margin: 0 auto;
    }

    .monitor {
      background: #6b7280;
      border-radius: 15px 15px 0 0;
      padding: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }

    .screen {
      background: #e0e7ff;
      border-radius: 8px;
      padding: 20px;
      min-height: 280px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    .books-shelf {
      display: flex;
      gap: 5px;
      align-items: flex-end;
    }

    .book {
      width: 40px;
      border-radius: 3px;
      box-shadow: 2px 2px 5px rgba(0,0,0,0.2);
    }

    .book1 { height: 180px; background: #dc2626; }
    .book2 { height: 160px; background: #2563eb; }
    .book3 { height: 200px; background: #059669; }
    .book4 { height: 140px; background: #f59e0b; }
    .book5 { height: 190px; background: #7c3aed; }
    .book6 { height: 170px; background: #dc2626; }
    .book7 { height: 150px; background: #0891b2; }
    .book8 { height: 185px; background: #ea580c; }

    .monitor-stand {
      width: 120px;
      height: 80px;
      background: #4b5563;
      margin: 0 auto;
      clip-path: polygon(30% 0%, 70% 0%, 100% 100%, 0% 100%);
    }

    .monitor-base {
      width: 200px;
      height: 15px;
      background: #6b7280;
      margin: 0 auto;
      border-radius: 50%;
    }

    .hero-right {
      flex: 1;
    }

    .hero-right h1 {
      font-size: 48px;
      color: #1e3a8a;
      margin-bottom: 20px;
      line-height: 1.2;
    }

    .hero-right h1 .library {
      display: block;
      font-size: 56px;
      font-weight: 800;
      color: #1e3a8a;
    }

    .hero-right p {
      font-size: 16px;
      color: #475569;
      line-height: 1.8;
      margin-bottom: 30px;
    }

    .btn-read-more {
      background: #ea580c;
      color: #fff;
      padding: 14px 35px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      transition: 0.3s;
      box-shadow: 0 5px 15px rgba(234,88,12,0.3);
    }

    .btn-read-more:hover {
      background: #c2410c;
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(234,88,12,0.4);
    }

    /* ===== FEATURES ===== */
    .features {
      background: #fff;
      padding: 80px 8%;
      border-radius: 50px 50px 0 0;
      margin-top: -30px;
      position: relative;
      z-index: 20;
    }

    .section-title {
      text-align: center;
      font-size: 38px;
      color: #1e3a8a;
      margin-bottom: 15px;
      font-weight: 700;
    }

    .section-subtitle {
      text-align: center;
      font-size: 16px;
      color: #64748b;
      margin-bottom: 50px;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
      margin-bottom: 60px;
    }

    .feature-card {
      background: #f8fafc;
      padding: 35px 25px;
      border-radius: 20px;
      text-align: center;
      transition: 0.3s;
      border: 3px solid transparent;
    }

    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }

    .feature-card:nth-child(1) {
      border-color: #3b82f6;
    }

    .feature-card:nth-child(2) {
      border-color: #10b981;
    }

    .feature-card:nth-child(3) {
      border-color: #f59e0b;
    }

    .feature-card:nth-child(4) {
      border-color: #ef4444;
    }

    .feature-icon {
      font-size: 55px;
      margin-bottom: 20px;
    }

    .feature-title {
      font-size: 20px;
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 12px;
    }

    .feature-desc {
      font-size: 14px;
      color: #64748b;
      line-height: 1.6;
    }

    /* ===== BOOKS SECTION ===== */
    .books-section {
      padding: 60px 0;
    }

    .books-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
      gap: 25px;
    }

    .book-card {
      background: #f8fafc;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
      transition: 0.3s;
      cursor: pointer;
      border: 2px solid transparent;
    }

    .book-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 35px rgba(0,0,0,0.15);
      border-color: #3b82f6;
    }

    .book-cover {
      width: 100%;
      height: 280px;
      object-fit: cover;
      background: #10b981;
    }

    .book-info {
      padding: 20px;
    }

    .book-title {
      font-size: 16px;
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 8px;
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    .book-author {
      font-size: 14px;
      color: #64748b;
      margin-bottom: 12px;
    }

    .book-badge {
      display: inline-block;
      padding: 5px 12px;
      background: #10b981;
      color: #fff;
      border-radius: 15px;
      font-size: 12px;
      font-weight: 600;
    }

    /* ===== CTA ===== */
    .cta {
      background: #1e3a8a;
      color: #fff;
      text-align: center;
      padding: 60px 8%;
      border-radius: 25px;
      margin: 60px 8% 0;
    }

    .cta h2 {
      font-size: 36px;
      margin-bottom: 20px;
    }

    .cta p {
      font-size: 18px;
      margin-bottom: 30px;
      opacity: 0.9;
    }

    .cta-buttons {
      display: flex;
      gap: 15px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-cta-primary {
      background: #ea580c;
      color: #fff;
      padding: 14px 35px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      transition: 0.3s;
    }

    .btn-cta-primary:hover {
      background: #c2410c;
      transform: translateY(-3px);
    }

    .btn-cta-secondary {
      background: #fff;
      color: #1e3a8a;
      padding: 14px 35px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: 600;
      display: inline-block;
      transition: 0.3s;
    }

    .btn-cta-secondary:hover {
      background: #f1f5f9;
      transform: translateY(-3px);
    }

    /* ===== FOOTER ===== */
    footer {
      background: #0f172a;
      color: #94a3b8;
      text-align: center;
      padding: 30px 8%;
      font-size: 14px;
      margin-top: 60px;
    }

    footer a {
      color: #3b82f6;
      text-decoration: none;
    }

    /* ===== LOGIN MODAL ===== */
    .login-overlay {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.8);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }

    .login-modal {
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      text-align: center;
      max-width: 400px;
      animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-modal h3 {
      font-size: 24px;
      color: #1e3a8a;
      margin-bottom: 15px;
    }

    .login-modal p {
      color: #64748b;
      margin-bottom: 25px;
    }

    .modal-buttons {
      display: flex;
      gap: 12px;
      justify-content: center;
    }

    .btn-modal {
      padding: 12px 28px;
      border-radius: 25px;
      text-decoration: none;
      font-weight: 600;
      transition: 0.3s;
    }

    .btn-modal-primary {
      background: #ea580c;
      color: #fff;
    }

    .btn-modal-primary:hover {
      background: #c2410c;
    }

    .btn-modal-secondary {
      background: #3b82f6;
      color: #fff;
    }

    .btn-modal-secondary:hover {
      background: #2563eb;
    }

    /* ===== RESPONSIVE ===== */
    @media(max-width: 968px) {
      .hero {
        flex-direction: column;
        text-align: center;
      }

      .hero-right h1 {
        font-size: 36px;
      }

      .hero-right h1 .library {
        font-size: 42px;
      }

      .cloud1, .cloud2, .cloud3 {
        display: none;
      }
    }

    @media(max-width: 768px) {
      header {
        flex-direction: column;
        gap: 20px;
      }

      nav {
        flex-wrap: wrap;
        justify-content: center;
      }

      .features {
        padding: 60px 5%;
      }

      .cta {
        margin: 40px 5% 0;
      }
    }
  </style>
</head>
<body>

<!-- CLOUDS -->
<div class="cloud cloud1"></div>
<div class="cloud cloud2"></div>
<div class="cloud cloud3"></div>

<!-- HEADER -->
<header>
  <div class="logo">
    📚 Pavilion Library
  </div>
  <nav>
    <a href="#" class="active">HOME</a>
    <a href="#features">FEATURES</a>
    <a href="#books">BOOKS</a>
    <a href="{{ route('login') }}">LOGIN</a>
    <a href="{{ route('register') }}">REGISTER</a>
  </nav>
</header>

<!-- HERO -->
<div class="hero">
  <div class="hero-left">
    <div class="computer-illustration">
      <div class="monitor">
        <div class="screen">
          <div class="books-shelf">
            <div class="book book1"></div>
            <div class="book book2"></div>
            <div class="book book3"></div>
            <div class="book book4"></div>
            <div class="book book5"></div>
            <div class="book book6"></div>
            <div class="book book7"></div>
            <div class="book book8"></div>
          </div>
        </div>
      </div>
      <div class="monitor-stand"></div>
      <div class="monitor-base"></div>
    </div>
  </div>

  <div class="hero-right">
    <h1>
      Online
      <span class="library">LIBRARY</span>
    </h1>
    <p>
      Pavilion Library adalah perpustakaan digital modern yang menyediakan ribuan koleksi buku untuk mendukung budaya literasi. 
      Akses mudah, kapan saja, di mana saja untuk menemukan buku favorit Anda.
    </p>
    <a href="#features" class="btn-read-more">Read more</a>
  </div>
</div>

<!-- FEATURES -->
<div class="features" id="features">
  <h2 class="section-title">✨ Fitur Pavilion Library</h2>
  <p class="section-subtitle">Berbagai layanan dan fitur untuk mendukung kegiatan literasi Anda</p>
  
  <div class="features-grid">
    <div class="feature-card" onclick="showLoginModal()">
      <div class="feature-icon">📚</div>
      <div class="feature-title">Peminjaman Buku</div>
      <div class="feature-desc">Pinjam buku favorit Anda dengan mudah dan cepat melalui sistem online yang terintegrasi</div>
    </div>

    <div class="feature-card" onclick="showLoginModal()">
      <div class="feature-icon">⭐</div>
      <div class="feature-title">Review & Rating</div>
      <div class="feature-desc">Bagikan pengalaman membaca Anda dan bantu anggota lain menemukan buku terbaik</div>
    </div>

    <div class="feature-card" onclick="showLoginModal()">
      <div class="feature-icon">📖</div>
      <div class="feature-title">Riwayat Peminjaman</div>
      <div class="feature-desc">Pantau riwayat peminjaman dan kelola buku yang sedang Anda pinjam dengan mudah</div>
    </div>

    <div class="feature-card" onclick="showLoginModal()">
      <div class="feature-icon">🔔</div>
      <div class="feature-title">Notifikasi Otomatis</div>
      <div class="feature-desc">Dapatkan pengingat otomatis untuk pengembalian buku dan update koleksi terbaru</div>
    </div>
  </div>

  <!-- BOOKS SECTION -->
  <div class="books-section" id="books">
    <h2 class="section-title">📚 Koleksi Buku Terbaru</h2>
    <p class="section-subtitle">Jelajahi buku-buku terbaru yang baru saja ditambahkan ke perpustakaan kami</p>
    
    <div class="books-grid">
      @forelse($bukuTerbaru as $buku)
      <div class="book-card" onclick="showLoginModal()">
        @if($buku->cover)
          <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover" alt="{{ $buku->judul }}">
        @else
          <div class="book-cover" style="display:flex; align-items:center; justify-content:center; color:white; font-size:24px;">
            📖
          </div>
        @endif
        <div class="book-info">
          <div class="book-title">{{ $buku->judul }}</div>
          <div class="book-author">{{ $buku->penulis }}</div>
          @if($buku->stok > 0)
            <span class="book-badge">Tersedia</span>
          @else
            <span class="book-badge" style="background:#ef4444;">Habis</span>
          @endif
        </div>
      </div>
      @empty
      <p style="grid-column: 1/-1; text-align:center; color:#94a3b8;">Belum ada buku tersedia</p>
      @endforelse
    </div>
  </div>

  <!-- POPULAR BOOKS -->
  <div class="books-section">
    <h2 class="section-title">🔥 Buku Paling Populer</h2>
    <p class="section-subtitle">Buku-buku favorit yang paling banyak dipinjam oleh anggota kami</p>
    
    <div class="books-grid">
      @forelse($bukuPopuler as $buku)
      <div class="book-card" onclick="showLoginModal()">
        @if($buku->cover)
          <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover" alt="{{ $buku->judul }}">
        @else
          <div class="book-cover" style="display:flex; align-items:center; justify-content:center; color:white; font-size:24px;">
            📖
          </div>
        @endif
        <div class="book-info">
          <div class="book-title">{{ $buku->judul }}</div>
          <div class="book-author">{{ $buku->penulis }}</div>
          <span class="book-badge" style="background:#f59e0b;">
            🔥 {{ $buku->peminjaman_count }} peminjaman
          </span>
        </div>
      </div>
      @empty
      <p style="grid-column: 1/-1; text-align:center; color:#94a3b8;">Belum ada data peminjaman</p>
      @endforelse
    </div>
  </div>
</div>

<!-- CTA -->
<div class="cta">
  <h2>Siap Memulai Perjalanan Literasi Anda?</h2>
  <p>Bergabunglah dengan ribuan anggota lainnya dan nikmati akses ke koleksi buku terlengkap</p>
  <div class="cta-buttons">
    <a href="{{ route('register') }}" class="btn-cta-primary">Daftar Sekarang - Gratis!</a>
    <a href="{{ route('login') }}" class="btn-cta-secondary">Sudah Punya Akun? Login</a>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <p>© 2026 Pavilion Library | Online Library - Jendela Ilmu Tanpa Batas</p>
  <p style="margin-top:10px;">
    <a href="{{ route('login') }}">Login</a> • 
    <a href="{{ route('register') }}">Register</a>
  </p>
</footer>

<!-- LOGIN REQUIRED MODAL -->
<div class="login-overlay" id="loginOverlay">
  <div class="login-modal">
    <h3>🔒 Login Diperlukan</h3>
    <p>Anda harus login atau mendaftar terlebih dahulu untuk mengakses fitur ini</p>
    <div class="modal-buttons">
      <a href="{{ route('login') }}" class="btn-modal btn-modal-primary">Login</a>
      <a href="{{ route('register') }}" class="btn-modal btn-modal-secondary">Daftar</a>
    </div>
    <p style="margin-top:20px;">
      <a href="#" onclick="closeLoginModal()" style="color:#64748b; font-size:14px;">Tutup</a>
    </p>
  </div>
</div>

<script>
function showLoginModal() {
  document.getElementById('loginOverlay').style.display = 'flex';
}

function closeLoginModal() {
  document.getElementById('loginOverlay').style.display = 'none';
  return false;
}

// Close modal when clicking outside
document.getElementById('loginOverlay').addEventListener('click', function(e) {
  if (e.target === this) {
    closeLoginModal();
  }
});

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});
</script>

</body>
</html>

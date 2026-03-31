<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Registrasi - Pavilion Library</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');
    
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Poppins', sans-serif;
    }
    
    body{
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background:#87CEEB;
        overflow-y:auto;
        padding:40px 20px;
        position:relative;
    }
    
    /* CLOUDS */
    .cloud {
        position: fixed;
        background: #fff;
        border-radius: 100px;
        opacity: 0.9;
        z-index:0;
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
        top: 10%;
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
        top: 20%;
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

    @keyframes float {
        0%, 100% {
            transform: translateY(0px);
        }
        50% {
            transform: translateY(-20px);
        }
    }
    
    .container{
        position:relative;
        z-index:2;
        width:100%;
        display:flex;
        justify-content:center;
        align-items:center;
        min-height:100vh;
    }
    
    .register-box{
        width:100%;
        max-width:450px;
        padding:45px;
        border-radius:20px;
        background:#fff;
        box-shadow:0 15px 40px rgba(0,0,0,0.2);
        text-align:center;
        color:#1e293b;
        transition:0.3s;
    }
    
    .register-box:hover{
        transform:translateY(-5px);
        box-shadow:0 20px 50px rgba(0,0,0,0.25);
    }

    .logo {
        font-size: 50px;
        margin-bottom: 10px;
    }
    
    .register-box h2{
        margin-bottom:10px;
        font-weight:600;
        letter-spacing:1px;
        color:#1e3a8a;
        font-size:26px;
    }

    .subtitle{
        font-size:13px;
        color:#64748b;
        margin-bottom:30px;
    }
    
    /* input */
    .input-box{
        margin-bottom:18px;
        text-align:left;
    }

    .input-box label{
        display:block;
        font-size:12px;
        color:#475569;
        margin-bottom:6px;
        font-weight:500;
    }

    .input-box label .required{
        color:#ef4444;
    }
    
    .input-box input{
        width:100%;
        padding:12px 14px;
        border-radius:10px;
        border:2px solid #e2e8f0;
        background:#f8fafc;
        color:#1e293b;
        font-size:14px;
        transition:0.3s;
    }
    
    .input-box input::placeholder{
        color:#94a3b8;
        font-size:13px;
    }
    
    .input-box input:focus{
        outline:none;
        border:2px solid #3b82f6;
        background:#fff;
        box-shadow:0 0 0 3px rgba(59,130,246,0.1);
    }

    .helper-text{
        font-size:11px;
        color:#64748b;
        margin-top:4px;
    }
    
    /* button */
    button{
        width:100%;
        padding:14px;
        border:none;
        border-radius:10px;
        background:#1e3a8a;
        color:white;
        font-size:16px;
        font-weight:600;
        cursor:pointer;
        transition:0.3s;
        margin-top:10px;
    }
    
    button:hover{
        background:#1e40af;
        transform:scale(1.02);
        box-shadow:0 5px 15px rgba(30,58,138,0.3);
    }
    
    /* alert */
    .alert{
        padding:10px 14px;
        border-radius:8px;
        margin-bottom:15px;
        font-size:12px;
        text-align:left;
    }

    .alert-success{
        background:#d1fae5;
        color:#065f46;
        border:1px solid #6ee7b7;
    }

    .alert-error{
        background:#fee2e2;
        color:#991b1b;
        border:1px solid #fca5a5;
    }

    .alert ul{
        margin:5px 0 0 20px;
        padding:0;
    }

    /* login link */
    .login-link{
        margin-top:20px;
        font-size:13px;
        color:#64748b;
    }

    .login-link a{
        color:#3b82f6;
        text-decoration:none;
        font-weight:600;
    }

    .login-link a:hover{
        text-decoration:underline;
    }

    .back-link {
        margin-top:10px;
    }

    .back-link a {
        color:#64748b;
        text-decoration:none;
        font-size:13px;
    }

    .back-link a:hover {
        color:#3b82f6;
    }

    /* info box */
    .info-box{
        background:#eff6ff;
        border:1px solid #bfdbfe;
        padding:10px;
        border-radius:8px;
        margin-top:15px;
        font-size:11px;
        color:#1e40af;
        text-align:left;
    }

    .info-box strong{
        color:#1e3a8a;
    }

    @media (max-width: 480px) {
      .register-box {
        padding: 30px 25px;
      }

      .register-box h2 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>

<!-- CLOUDS -->
<div class="cloud cloud1"></div>
<div class="cloud cloud2"></div>

<div class="container">
  <div class="register-box">
    <div class="logo">📚</div>
    <h2>DAFTAR AKUN BARU</h2>
    <p class="subtitle">Bergabunglah dengan Pavilion Library</p>

    @if(session('success'))
      <div class="alert alert-success">
        ✓ {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="alert alert-error">
        ✗ {{ session('error') }}
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-error">
        <div>
          <strong>Terjadi kesalahan:</strong>
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    @endif

    <form action="{{ route('register.proses') }}" method="POST" id="registerForm" autocomplete="off">
      @csrf
      
      <div class="input-box">
        <label>Nama Lengkap <span class="required">*</span></label>
        <input 
          type="text" 
          name="name" 
          value="{{ old('name') }}"
          placeholder="Masukkan nama lengkap" 
          autocomplete="off"
          required
          minlength="3">
        <div class="helper-text">Minimal 3 karakter</div>
      </div>

      <div class="input-box">
        <label>Email (Gmail) <span class="required">*</span></label>
        <input 
          type="email" 
          name="email" 
          value="{{ old('email') }}"
          placeholder="contoh@gmail.com" 
          autocomplete="off"
          required
          pattern="[a-zA-Z0-9._%+-]+@gmail\.com$">
        <div class="helper-text">Hanya email Gmail yang diperbolehkan</div>
      </div>

      <div class="input-box">
        <label>Nomor Telepon <span class="required">*</span></label>
        <input 
          type="tel" 
          name="telepon" 
          value="{{ old('telepon') }}"
          placeholder="08xxxxxxxxxx" 
          autocomplete="off"
          required
          pattern="[0-9]{10,15}"
          minlength="10"
          maxlength="15">
        <div class="helper-text">10-15 digit angka</div>
      </div>

      <div class="input-box">
        <label>Password <span class="required">*</span></label>
        <input 
          type="password" 
          name="password" 
          id="password"
          placeholder="Minimal 6 karakter" 
          autocomplete="new-password"
          required
          minlength="6">
        <div class="helper-text">Minimal 6 karakter</div>
      </div>

      <div class="input-box">
        <label>Konfirmasi Password <span class="required">*</span></label>
        <input 
          type="password" 
          name="password_confirmation" 
          id="password_confirmation"
          placeholder="Ketik ulang password" 
          autocomplete="new-password"
          required
          minlength="6">
        <div class="helper-text">Ketik ulang password</div>
      </div>

      <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="login-link">
      Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
    </div>

    <div class="back-link">
      <a href="{{ route('landing') }}">← Kembali ke Beranda</a>
    </div>

    <div class="info-box">
      <strong>Catatan:</strong><br>
      • Gunakan email Gmail yang valid<br>
      • Password minimal 6 karakter<br>
      • Setelah daftar, Anda langsung bisa mengakses perpustakaan
    </div>
  </div>
</div>

  <script>
    // Form validation
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      const email = document.querySelector('input[name="email"]').value;
      const password = document.getElementById('password').value;
      const passwordConfirm = document.getElementById('password_confirmation').value;
      const telepon = document.querySelector('input[name="telepon"]').value;

      // Validasi Gmail
      if (!email.toLowerCase().endsWith('@gmail.com')) {
        e.preventDefault();
        alert('Hanya email Gmail yang diperbolehkan!');
        return false;
      }

      // Validasi password match
      if (password !== passwordConfirm) {
        e.preventDefault();
        alert('Password dan konfirmasi password tidak cocok!');
        return false;
      }

      // Validasi password length
      if (password.length < 6) {
        e.preventDefault();
        alert('Password minimal 6 karakter!');
        return false;
      }

      // Validasi nomor telepon
      if (telepon.length < 10 || telepon.length > 15) {
        e.preventDefault();
        alert('Nomor telepon harus 10-15 digit!');
        return false;
      }

      // Validasi nomor telepon hanya angka
      if (!/^\d+$/.test(telepon)) {
        e.preventDefault();
        alert('Nomor telepon hanya boleh berisi angka!');
        return false;
      }
    });

    // Auto hide alert after 5 seconds
    setTimeout(function() {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
      });
    }, 5000);
  </script>

</body>
</html>

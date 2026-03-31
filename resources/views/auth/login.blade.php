<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login - Pavilion Library</title>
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
        position:relative;
        overflow:hidden;
    }
    
    /* CLOUDS */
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
    }
    
    .login-box{
        width:400px;
        padding:45px;
        border-radius:20px;
        background:#fff;
        box-shadow:0 15px 40px rgba(0,0,0,0.2);
        text-align:center;
        color:#1e293b;
        transition:0.3s;
    }
    
    .login-box:hover{
        transform:translateY(-5px);
        box-shadow:0 20px 50px rgba(0,0,0,0.25);
    }

    .logo {
        font-size: 50px;
        margin-bottom: 10px;
    }
    
    .login-box h2{
        margin-bottom:10px;
        font-weight:600;
        letter-spacing:1px;
        color:#1e3a8a;
        font-size:28px;
    }

    .subtitle {
        color:#64748b;
        font-size:14px;
        margin-bottom:30px;
    }
    
    /* input */
    .input-box{
        margin-bottom:20px;
        text-align:left;
    }

    .input-box label{
        display:block;
        font-size:13px;
        color:#475569;
        margin-bottom:6px;
        font-weight:500;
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
    
    /* error */
    .error{
        background:#fee2e2;
        color:#991b1b;
        padding:12px;
        border-radius:8px;
        margin-bottom:15px;
        font-size:13px;
        border:1px solid #fca5a5;
    }

    .alert-success{
        background:#d1fae5;
        color:#065f46;
        padding:12px;
        border-radius:8px;
        margin-bottom:15px;
        font-size:13px;
        border:1px solid #6ee7b7;
    }

    /* register link */
    .register-link{
        margin-top:20px;
        font-size:14px;
        color:#64748b;
    }

    .register-link a{
        color:#3b82f6;
        text-decoration:none;
        font-weight:600;
    }

    .register-link a:hover{
        text-decoration:underline;
    }

    /* info box */
    .info-box{
        background:#eff6ff;
        border:1px solid #bfdbfe;
        padding:12px;
        border-radius:8px;
        margin-top:15px;
        font-size:11px;
        color:#1e40af;
        text-align:left;
    }

    .info-box strong{
        color:#1e3a8a;
    }

    .back-link {
        margin-top:15px;
    }

    .back-link a {
        color:#64748b;
        text-decoration:none;
        font-size:13px;
    }

    .back-link a:hover {
        color:#3b82f6;
    }
</style>
</head>

<body>

<!-- CLOUDS -->
<div class="cloud cloud1"></div>
<div class="cloud cloud2"></div>

<div class="container">
    <div class="login-box">
        <div class="logo">📚</div>
        <h2>WELCOME BACK</h2>
        <p class="subtitle">Login ke Pavilion Library</p>

        @if(session('success'))
            <div class="alert-success">
                ✓ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error">✗ {{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" autocomplete="off">
            @csrf

            <div class="input-box">
                <label>Email</label>
                <input type="email" name="email" placeholder="contoh@gmail.com" autocomplete="off" required>
            </div>

            <div class="input-box">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" autocomplete="new-password" required>
            </div>

            <button type="submit">Masuk</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </div>

        <div class="back-link">
            <a href="{{ route('landing') }}">← Kembali ke Beranda</a>
        </div>

        <div class="info-box">
            <strong>Demo Login:</strong><br>
            Admin: admin@gmail.com<br>
            User: budi@gmail.com / siti@gmail.com<br>
            Password: 123456
        </div>
    </div>
</div>

</body>
</html>

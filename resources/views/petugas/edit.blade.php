<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Petugas - Admin Pavilion</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    background:#87CEEB;
    min-height:100vh;
}

.content{
    margin-left:280px;
    padding:40px;
}

.header{
    margin-bottom:30px;
}

.header h1{
    font-size:28px;
    color:#1e293b;
    margin-bottom:8px;
}

.breadcrumb{
    font-size:14px;
    color:#64748b;
}

.breadcrumb a{
    color:#3b82f6;
    text-decoration:none;
}

.breadcrumb a:hover{
    text-decoration:underline;
}

.card{
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    max-width:600px;
}

.form-group{
    margin-bottom:25px;
}

.form-label{
    display:block;
    font-weight:600;
    color:#1e293b;
    margin-bottom:8px;
    font-size:14px;
}

.form-label .required{
    color:#ef4444;
}

.form-input{
    width:100%;
    padding:12px 16px;
    border:2px solid #e2e8f0;
    border-radius:10px;
    font-size:14px;
    transition:0.3s;
    font-family:'Poppins',sans-serif;
}

.form-input:focus{
    outline:none;
    border-color:#3b82f6;
    box-shadow:0 0 0 3px rgba(59,130,246,0.1);
}

.form-input.error{
    border-color:#ef4444;
}

.form-help{
    font-size:12px;
    color:#64748b;
    margin-top:5px;
}

.error-message{
    font-size:12px;
    color:#ef4444;
    margin-top:5px;
}

.form-actions{
    display:flex;
    gap:12px;
    margin-top:30px;
}

.btn{
    padding:12px 28px;
    border:none;
    border-radius:10px;
    font-size:14px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    text-decoration:none;
    display:inline-block;
}

.btn-primary{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(59,130,246,0.4);
}

.btn-secondary{
    background:#e2e8f0;
    color:#475569;
}

.btn-secondary:hover{
    background:#cbd5e1;
}

.alert{
    padding:15px 20px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:14px;
}

.alert-error{
    background:#fee2e2;
    color:#991b1b;
    border:1px solid #fca5a5;
}

.password-toggle{
    position:relative;
}

.password-toggle .toggle-btn{
    position:absolute;
    right:12px;
    top:50%;
    transform:translateY(-50%);
    background:none;
    border:none;
    cursor:pointer;
    font-size:18px;
    color:#64748b;
}

.info-box{
    background:#dbeafe;
    border:1px solid #93c5fd;
    border-radius:10px;
    padding:12px 16px;
    margin-bottom:25px;
    font-size:13px;
    color:#1e40af;
}

</style>
</head>
<body>

@include('components.sidebar')

<div class="content">

    <div class="header">
        <h1>✏️ Edit Data Petugas</h1>
        <div class="breadcrumb">
            <a href="{{ route('petugas.index') }}">Data Petugas</a> / Edit Petugas
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <strong>❌ Terjadi kesalahan:</strong>
            <ul style="margin:10px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <form action="{{ route('petugas.update', $petugas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">
                    Nama Lengkap <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    name="name" 
                    class="form-input @error('name') error @enderror" 
                    value="{{ old('name', $petugas->name) }}"
                    placeholder="Masukkan nama lengkap petugas"
                    required
                >
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    Email <span class="required">*</span>
                </label>
                <input 
                    type="email" 
                    name="email" 
                    class="form-input @error('email') error @enderror" 
                    value="{{ old('email', $petugas->email) }}"
                    placeholder="contoh@gmail.com"
                    required
                >
                <div class="form-help">Email harus menggunakan @gmail.com</div>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="info-box">
                💡 <strong>Info:</strong> Kosongkan password jika tidak ingin mengubahnya
            </div>

            <div class="form-group">
                <label class="form-label">
                    Password Baru
                </label>
                <div class="password-toggle">
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        class="form-input @error('password') error @enderror" 
                        placeholder="Kosongkan jika tidak ingin mengubah"
                    >
                    <button type="button" class="toggle-btn" onclick="togglePassword()">
                        👁️
                    </button>
                </div>
                <div class="form-help">Password minimal 6 karakter (opsional)</div>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">
                    No Telepon
                </label>
                <input 
                    type="text" 
                    name="telepon" 
                    class="form-input @error('telepon') error @enderror" 
                    value="{{ old('telepon', $petugas->telepon) }}"
                    placeholder="08xxxxxxxxxx"
                >
                <div class="form-help">Opsional - untuk keperluan kontak</div>
                @error('telepon')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    ✅ Update Petugas
                </button>
                <a href="{{ route('petugas.index') }}" class="btn btn-secondary">
                    ❌ Batal
                </a>
            </div>

        </form>
    </div>

</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.querySelector('.toggle-btn');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}
</script>

</body>
</html>

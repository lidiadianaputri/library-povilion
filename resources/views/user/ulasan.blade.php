<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Beri Ulasan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px 20px;
}

.container{
    max-width:600px;
    width:100%;
    background:white;
    border-radius:20px;
    padding:40px;
    box-shadow:0 20px 60px rgba(0,0,0,0.3);
}

.header{
    text-align:center;
    margin-bottom:30px;
}

.header h1{
    font-size:28px;
    color:#1e293b;
    margin-bottom:10px;
}

.header p{
    color:#64748b;
    font-size:14px;
}

.book-preview{
    background:#f8fafc;
    padding:20px;
    border-radius:12px;
    margin-bottom:30px;
    display:flex;
    gap:15px;
    align-items:center;
}

.book-cover-small{
    width:80px;
    height:110px;
    border-radius:8px;
    object-fit:cover;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.book-info{
    flex:1;
}

.book-title{
    font-size:18px;
    font-weight:600;
    color:#1e293b;
    margin-bottom:5px;
}

.book-author{
    font-size:14px;
    color:#64748b;
}

.form-group{
    margin-bottom:25px;
}

.form-label{
    display:block;
    font-size:14px;
    font-weight:600;
    color:#1e293b;
    margin-bottom:10px;
}

.rating-input{
    display:flex;
    gap:8px;
    flex-direction:row-reverse;
    justify-content:flex-end;
}

.rating-input input{
    display:none;
}

.rating-input label{
    font-size:42px;
    cursor:pointer;
    color:#d1d5db;
    transition: color 0.15s ease;
    line-height: 1;
}

.rating-input label:hover,
.rating-input label:hover ~ label,
.rating-input input:checked ~ label{
    color:#fbbf24;
}

textarea{
    width:100%;
    padding:15px;
    border:2px solid #e2e8f0;
    border-radius:10px;
    font-size:14px;
    resize:vertical;
    min-height:120px;
    font-family:'Poppins',sans-serif;
}

textarea:focus{
    outline:none;
    border-color:#667eea;
}

.btn-group{
    display:flex;
    gap:10px;
}

.btn{
    flex:1;
    padding:14px;
    border:none;
    border-radius:10px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
}

.btn-primary{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
}

.btn-primary:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(102,126,234,0.4);
}

.btn-secondary{
    background:#e2e8f0;
    color:#475569;
}

.btn-secondary:hover{
    background:#cbd5e1;
}

.alert{
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:14px;
}

.alert-error{
    background:#fee2e2;
    color:#991b1b;
    border:1px solid#fca5a5;
}

</style>
</head>
<body>

<div class="container">
    
    <div class="header">
        <h1>⭐ Beri Ulasan</h1>
        <p>Bagikan pengalaman Anda membaca buku ini</p>
    </div>

    @if(session('error'))
        <div class="alert alert-error">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="book-preview">
        @if($peminjaman->buku->cover)
            <img src="{{ asset('storage/' . $peminjaman->buku->cover) }}" class="book-cover-small">
        @else
            <img src="https://via.placeholder.com/80x110?text=Buku" class="book-cover-small">
        @endif

        <div class="book-info">
            <div class="book-title">{{ $peminjaman->buku->judul }}</div>
            <div class="book-author">{{ $peminjaman->buku->penulis }}</div>
        </div>
    </div>

    <form action="{{ route('user.riwayat.ulasan.store', $peminjaman->id) }}" method="POST">
        @csrf

        <div class="form-group">
            <label class="form-label">Rating Buku</label>
            <div class="rating-input">
                <input type="radio" name="rating" value="5" id="star5" required>
                <label for="star5">★</label>
                
                <input type="radio" name="rating" value="4" id="star4">
                <label for="star4">★</label>
                
                <input type="radio" name="rating" value="3" id="star3">
                <label for="star3">★</label>
                
                <input type="radio" name="rating" value="2" id="star2">
                <label for="star2">★</label>
                
                <input type="radio" name="rating" value="1" id="star1">
                <label for="star1">★</label>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Ulasan Anda</label>
            <textarea name="pesan" placeholder="Ceritakan pengalaman Anda membaca buku ini... (minimal 10 karakter)" required></textarea>
        </div>

        <div class="btn-group">
            <a href="{{ route('user.riwayat') }}" class="btn btn-secondary">
                ← Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                ⭐ Kirim Ulasan
            </button>
        </div>

    </form>

</div>

</body>
</html>

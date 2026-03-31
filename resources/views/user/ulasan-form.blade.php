<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tulis Ulasan - {{ $buku->judul }}</title>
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
    max-width:700px;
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
    padding:25px;
    border-radius:15px;
    margin-bottom:30px;
    display:flex;
    gap:20px;
    align-items:flex-start;
}

.book-cover{
    width:120px;
    height:160px;
    border-radius:10px;
    object-fit:cover;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}

.book-info{
    flex:1;
}

.book-title{
    font-size:20px;
    font-weight:700;
    color:#1e293b;
    margin-bottom:8px;
    line-height:1.3;
}

.book-meta{
    font-size:14px;
    color:#64748b;
    margin-bottom:5px;
}

.form-group{
    margin-bottom:25px;
}

.form-label{
    display:block;
    font-size:15px;
    font-weight:600;
    color:#1e293b;
    margin-bottom:12px;
}

.rating-input{
    display:flex;
    gap:10px;
    flex-direction:row-reverse;
    justify-content:flex-end;
}

.rating-input input{
    display:none;
}

.rating-input label{
    font-size:45px;
    cursor:pointer;
    color:#cbd5e1;
    transition:0.2s;
}

.rating-input label:hover,
.rating-input label:hover ~ label,
.rating-input input:checked ~ label{
    color:#fbbf24;
    transform:scale(1.1);
}

.rating-helper{
    margin-top:10px;
    font-size:13px;
    color:#64748b;
    text-align:center;
}

textarea{
    width:100%;
    padding:15px;
    border:2px solid #e2e8f0;
    border-radius:12px;
    font-size:14px;
    resize:vertical;
    min-height:150px;
    font-family:'Poppins',sans-serif;
    line-height:1.6;
}

textarea:focus{
    outline:none;
    border-color:#667eea;
    box-shadow:0 0 0 3px rgba(102,126,234,0.1);
}

.char-counter{
    text-align:right;
    font-size:12px;
    color:#94a3b8;
    margin-top:5px;
}

.btn-group{
    display:flex;
    gap:12px;
}

.btn{
    flex:1;
    padding:15px;
    border:none;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
    text-decoration:none;
    text-align:center;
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
    border:1px solid #fca5a5;
}

.tips{
    background:#eff6ff;
    border-left:4px solid #3b82f6;
    padding:15px;
    border-radius:8px;
    margin-bottom:25px;
}

.tips-title{
    font-weight:600;
    color:#1e40af;
    margin-bottom:8px;
    font-size:14px;
}

.tips-list{
    font-size:13px;
    color:#475569;
    line-height:1.8;
    padding-left:20px;
}

</style>
</head>
<body>

<div class="container">
    
    <div class="header">
        <h1>⭐ Tulis Ulasan Buku</h1>
        <p>Bagikan pengalaman dan pendapat Anda tentang buku ini</p>
    </div>

    @if(session('error'))
        <div class="alert alert-error">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="book-preview">
        @if($buku->cover)
            <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover">
        @else
            <img src="https://via.placeholder.com/120x160?text=Buku" class="book-cover">
        @endif

        <div class="book-info">
            <div class="book-title">{{ $buku->judul }}</div>
            <div class="book-meta">📝 Penulis: {{ $buku->penulis }}</div>
            <div class="book-meta">🏢 Penerbit: {{ $buku->penerbit }}</div>
            <div class="book-meta">📂 Kategori: {{ $buku->kategori }}</div>
            <div class="book-meta">📅 Tahun: {{ $buku->tahun }}</div>
            <div style="margin-top:10px; padding:8px 12px; background:#d1fae5; color:#065f46; border-radius:8px; font-size:12px; font-weight:600;">
                ✓ Anda pernah meminjam buku ini
            </div>
        </div>
    </div>

    <div class="tips">
        <div class="tips-title">💡 Tips Menulis Ulasan yang Baik:</div>
        <ul class="tips-list">
            <li>Ceritakan kesan pertama Anda tentang buku ini</li>
            <li>Bagikan bagian favorit atau yang paling berkesan</li>
            <li>Jelaskan apa yang Anda sukai atau tidak sukai</li>
            <li>Rekomendasikan untuk siapa buku ini cocok dibaca</li>
        </ul>
    </div>

    <form action="{{ route('user.ulasan.store') }}" method="POST" id="ulasanForm">
        @csrf
        <input type="hidden" name="buku_id" value="{{ $buku->id }}">

        <div class="form-group">
            <label class="form-label">Rating Buku</label>
            <div class="rating-input">
                <input type="radio" name="rating" value="5" id="star5" required>
                <label for="star5">⭐</label>
                
                <input type="radio" name="rating" value="4" id="star4">
                <label for="star4">⭐</label>
                
                <input type="radio" name="rating" value="3" id="star3">
                <label for="star3">⭐</label>
                
                <input type="radio" name="rating" value="2" id="star2">
                <label for="star2">⭐</label>
                
                <input type="radio" name="rating" value="1" id="star1">
                <label for="star1">⭐</label>
            </div>
            <div class="rating-helper">Klik bintang untuk memberikan rating</div>
        </div>

        <div class="form-group">
            <label class="form-label">Ulasan Anda</label>
            <textarea 
                name="pesan" 
                id="ulasanText"
                placeholder="Tulis ulasan Anda di sini... Ceritakan pengalaman membaca, kesan, dan pendapat Anda tentang buku ini. Minimal 10 karakter, maksimal 1000 karakter." 
                required
                maxlength="1000"></textarea>
            <div class="char-counter">
                <span id="charCount">0</span> / 1000 karakter
            </div>
        </div>

        <div class="btn-group">
            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                ← Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                ⭐ Kirim Ulasan
            </button>
        </div>

    </form>

</div>

<script>
// Character counter
const textarea = document.getElementById('ulasanText');
const charCount = document.getElementById('charCount');

textarea.addEventListener('input', function() {
    charCount.textContent = this.value.length;
});

// Form validation
document.getElementById('ulasanForm').addEventListener('submit', function(e) {
    const rating = document.querySelector('input[name="rating"]:checked');
    const ulasan = textarea.value.trim();

    if (!rating) {
        e.preventDefault();
        alert('Silakan pilih rating bintang');
        return;
    }

    if (ulasan.length < 10) {
        e.preventDefault();
        alert('Ulasan minimal 10 karakter');
        return;
    }
});
</script>

</body>
</html>

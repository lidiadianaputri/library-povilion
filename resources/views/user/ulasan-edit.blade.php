<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Ulasan - {{ $ulasan->buku->judul }}</title>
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

</style>
</head>
<body>

<div class="container">
    
    <div class="header">
        <h1>✏️ Edit Ulasan</h1>
        <p>Perbarui ulasan Anda tentang buku ini</p>
    </div>

    @if(session('error'))
        <div class="alert alert-error">
            ❌ {{ session('error') }}
        </div>
    @endif

    <div class="book-preview">
        @if($ulasan->buku->cover)
            <img src="{{ asset('storage/' . $ulasan->buku->cover) }}" class="book-cover">
        @else
            <img src="https://via.placeholder.com/120x160?text=Buku" class="book-cover">
        @endif

        <div class="book-info">
            <div class="book-title">{{ $ulasan->buku->judul }}</div>
            <div class="book-meta">📝 Penulis: {{ $ulasan->buku->penulis }}</div>
            <div class="book-meta">🏢 Penerbit: {{ $ulasan->buku->penerbit }}</div>
            <div class="book-meta">📂 Kategori: {{ $ulasan->buku->kategori }}</div>
            <div class="book-meta">📅 Tahun: {{ $ulasan->buku->tahun }}</div>
        </div>
    </div>

    <form action="{{ route('user.ulasan.update', $ulasan->id) }}" method="POST" id="ulasanForm">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label">Rating Buku</label>
            <div class="rating-input">
                <input type="radio" name="rating" value="5" id="star5" {{ $ulasan->rating == 5 ? 'checked' : '' }} required>
                <label for="star5">⭐</label>
                
                <input type="radio" name="rating" value="4" id="star4" {{ $ulasan->rating == 4 ? 'checked' : '' }}>
                <label for="star4">⭐</label>
                
                <input type="radio" name="rating" value="3" id="star3" {{ $ulasan->rating == 3 ? 'checked' : '' }}>
                <label for="star3">⭐</label>
                
                <input type="radio" name="rating" value="2" id="star2" {{ $ulasan->rating == 2 ? 'checked' : '' }}>
                <label for="star2">⭐</label>
                
                <input type="radio" name="rating" value="1" id="star1" {{ $ulasan->rating == 1 ? 'checked' : '' }}>
                <label for="star1">⭐</label>
            </div>
            <div class="rating-helper">Klik bintang untuk mengubah rating</div>
        </div>

        <div class="form-group">
            <label class="form-label">Ulasan Anda</label>
            <textarea 
                name="pesan" 
                id="ulasanText"
                placeholder="Tulis ulasan Anda di sini... (minimal 10 karakter, maksimal 1000 karakter)" 
                required
                maxlength="1000">{{ $ulasan->pesan }}</textarea>
            <div class="char-counter">
                <span id="charCount">{{ strlen($ulasan->pesan) }}</span> / 1000 karakter
            </div>
        </div>

        <div class="btn-group">
            <a href="{{ route('user.ulasan.index') }}" class="btn btn-secondary">
                ← Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                💾 Simpan Perubahan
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

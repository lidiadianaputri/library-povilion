<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Buku</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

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
    position:relative;
    overflow-x:hidden;
}

/* ================= MAIN ================= */
.main{
    margin-left:280px;
    padding:40px;
    position:relative;
    z-index:1;
}

/* ================= HEADER ================= */
.page-title{
    background:linear-gradient(135deg,#1e3a8a,#1e40af);
    color:white;
    padding:25px 30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(30,58,138,0.3);
    margin-bottom:30px;
    font-size:24px;
    font-weight:700;
}

/* ================= CARD ================= */
.card{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:35px;
    box-shadow:0 15px 35px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-3px);
}

/* ================= FORM ================= */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.form-grid input,
.form-grid select{
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #dcdcdc;
    font-size:14px;
    transition:0.3s;
    background:#f9fafc;
}

.form-grid input:focus,
.form-grid select:focus{
    border-color:#1e3c72;
    box-shadow:0 0 0 3px rgba(30,60,114,0.15);
    outline:none;
    background:white;
}

/* ================= BUTTON ================= */
.btn{
    border:none;
    padding:10px 18px;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
    color:white;
    transition:all .3s ease;
}

.btn-add{ 
    background:linear-gradient(135deg,#2ecc71,#27ae60);
}

.btn-edit{ 
    background:linear-gradient(135deg,#3498db,#2980b9);
}

.btn-delete{ 
    background:linear-gradient(135deg,#e74c3c,#c0392b);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 18px rgba(0,0,0,0.15);
}

/* ================= GRID ================= */
.book-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:25px;
}

/* ================= BOOK CARD ================= */
.book-card{
    background:white;
    padding:20px;
    border-radius:22px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.3s;
    position:relative;
}

.book-card:hover{
    transform:translateY(-8px);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

/* Cover */
.book-cover{
    width:100%;
    height:260px;
    object-fit:cover;
    border-radius:14px;
    margin-bottom:15px;
    transition:0.3s;
}

.book-card:hover .book-cover{
    transform:scale(1.05);
}

/* Text */
.book-card h4{
    margin-bottom:8px;
    font-size:16px;
    font-weight:600;
}

.book-card p{
    font-size:13px;
    color:#555;
    margin:3px 0;
}

.book-card b{
    color:#1e3c72;
}

/* Action Buttons */
.action{
    margin-top:12px;
    display:flex;
    justify-content:center;
    gap:8px;
    flex-wrap:wrap;
}

/* Responsive */
@media(max-width:768px){
    .main{
        margin-left:0;
        padding:20px;
    }

    .form-grid{
        grid-template-columns:1fr;
    }
}
</style>

</head>

<body>

@include('components.clouds')
@include('components.sidebar')

<div class="main">

<h2 class="page-title">📚 Data Buku Pavilion</h2>

{{-- ================= FORM ================= --}}
<div class="card">
<form id="bookForm" action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="_method" id="methodField" value="POST">

    <div class="form-grid">
        <input type="text" id="judul" name="judul" placeholder="Judul Buku" required>
        <input type="text" id="penulis" name="penulis" placeholder="Penulis" required>
        <input type="text" id="penerbit" name="penerbit" placeholder="Penerbit" required>

        <select id="kategori" name="kategori" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategori as $k)
                <option value="{{ $k->nama }}">{{ $k->nama }}</option>
            @endforeach
        </select>

        <input type="number" id="tahun" name="tahun" placeholder="Tahun" required>
        <input type="number" id="stok" name="stok" placeholder="Stok Buku" required>
        <input type="file" name="cover">
    </div>

    <br>

    <button type="submit" class="btn btn-add" id="submitBtn">+ Simpan Buku</button>
    <button type="button" onclick="resetForm()" class="btn" style="background:#6b7280">Reset</button>

</form>
</div>

{{-- ================= LIST ================= --}}
<div class="book-grid">
@forelse($buku as $item)
    <div class="book-card">
        @if($item->cover)
            <img src="{{ asset('storage/'.$item->cover) }}" class="book-cover">
        @else
            <img src="https://via.placeholder.com/300x400?text=No+Cover" class="book-cover">
        @endif

        <h4>{{ $item->judul }}</h4>
        <p>Penulis : {{ $item->penulis }}</p>
        <p>Penerbit : {{ $item->penerbit }}</p>
        <p>Kategori : {{ $item->kategori }}</p>
        <p>Tahun : {{ $item->tahun }}</p>
        <p><b>Stok : {{ $item->stok }}</b></p>

        <div class="action">
            {{-- BUTTON EDIT --}}
            <button class="btn btn-edit"
                onclick="editBook(
                    {{ $item->id }},
                    '{{ addslashes($item->judul) }}',
                    '{{ addslashes($item->penulis) }}',
                    '{{ addslashes($item->penerbit) }}',
                    '{{ addslashes($item->kategori) }}',
                    '{{ $item->tahun }}',
                    '{{ $item->stok }}',
                    '{{ route('buku.update', $item->id) }}'
                )">
                Edit
            </button>

            {{-- BUTTON HAPUS --}}
            <form action="{{ route('buku.destroy',$item->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete">Hapus</button>
            </form>

            {{-- FORM PINJAM --}}
        
        </div>
    </div>
@empty
    <p>Belum ada data buku.</p>
@endforelse
</div>

{{-- ================= SCRIPT ================= --}}
<script>
function editBook(id, judul, penulis, penerbit, kategori, tahun, stok, updateUrl){
    document.getElementById('judul').value = judul;
    document.getElementById('penulis').value = penulis;
    document.getElementById('penerbit').value = penerbit;
    document.getElementById('tahun').value = tahun;
    document.getElementById('stok').value = stok;

    // Set kategori select
    const kategoriSelect = document.getElementById('kategori');
    for(let i = 0; i < kategoriSelect.options.length; i++){
        if(kategoriSelect.options[i].value === kategori){
            kategoriSelect.selectedIndex = i;
            break;
        }
    }

    let form = document.getElementById('bookForm');
    form.action = updateUrl;
    document.getElementById('methodField').value = "PUT";
    document.getElementById('submitBtn').innerText = "💾 Update Buku";

    window.scrollTo({top:0, behavior:'smooth'});
}

function resetForm(){
    let form = document.getElementById('bookForm');
    form.action = "{{ route('buku.store') }}";
    document.getElementById('methodField').value = "POST";
    document.getElementById('submitBtn').innerText = "+ Simpan Buku";
    form.reset();
}
</script>

</div> {{-- END MAIN --}}

</body>
</html>
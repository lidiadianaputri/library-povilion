<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kategori Buku</title>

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
}

/* ================= MAIN (SAMAKAN DENGAN DATA BUKU) ================= */
.main{
    margin-left:280px;
    padding:40px;
    position:relative;
    z-index:1;
}

/* ================= HEADER ================= */
.header{
    background:linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:25px 30px;
    border-radius:18px;
    box-shadow:0 15px 30px rgba(0,0,0,0.15);
    margin-bottom:35px;
}

.header h1{
    font-size:24px;
    font-weight:600;
}

/* ================= TOOLBAR ================= */
.toolbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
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

.btn-delete{
    background:linear-gradient(135deg,#e74c3c,#c0392b);
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 18px rgba(0,0,0,0.15);
}

/* ================= FORM ================= */
.form-box{
    display:none;
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
}

.form-box input{
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
    margin-right:10px;
    margin-bottom:10px;
}

/* ================= GRID ================= */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:25px;
}

/* ================= CARD ================= */
.card{
    background:white;
    padding:25px;
    border-radius:22px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
    transition:0.3s;
    text-align:center;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 40px rgba(0,0,0,0.12);
}

.card h3{
    margin-bottom:10px;
}

.card p{
    font-size:14px;
    color:#555;
    margin-bottom:15px;
}

/* ================= STATS ================= */
.stats{
    margin-top:40px;
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
}

.stat-card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 15px 30px rgba(0,0,0,0.08);
    font-size:18px;
    font-weight:600;
}
</style>
</head>

<body>

@include('components.clouds')
@include('components.sidebar')

<div class="main">

    <!-- HEADER -->
    <div class="header">
        <h1>📂 Kategori Buku</h1>
        <p>Kelola semua kategori buku di sini</p>
    </div>

    <!-- TOOLBAR -->
    <div class="toolbar">
        <h2>Daftar Kategori</h2>

        <button class="btn btn-add"
            onclick="document.getElementById('formKategori').style.display='block'">
            + Tambah Kategori
        </button>
    </div>

    <!-- FORM TAMBAH -->
    <div id="formKategori" class="form-box">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <input type="text" name="nama" placeholder="Nama kategori" required>
            <input type="text" name="deskripsi" placeholder="Deskripsi">
            <button class="btn btn-add">Simpan</button>
        </form>
    </div>

    <!-- LIST -->
    <div class="grid">
        @forelse($kategori as $k)
        <div class="card">
            <h3>📚 {{ $k->nama }}</h3>
            <p>{{ $k->deskripsi ?? 'Tidak ada deskripsi' }}</p>

            <form action="{{ route('kategori.destroy',$k->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-delete"
                    onclick="return confirm('Yakin hapus kategori ini?')">
                    Hapus
                </button>
            </form>
        </div>
        @empty
        <div class="card">
            Belum ada kategori
        </div>
        @endforelse
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="stat-card">
            📖 Total Buku : {{ $totalBuku ?? 0 }}
        </div>

        <div class="stat-card">
            ⭐ Total Ulasan : {{ $totalUlasan ?? 0 }}
        </div>
    </div>

</div>

</body>
</html>

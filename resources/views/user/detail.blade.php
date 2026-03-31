<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Buku</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

body{
    min-height:100vh;
    background:linear-gradient(135deg,#0f172a,#1e293b,#334155);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:40px;
    color:white;
}

/* MAIN CARD */
.container{
    max-width:1000px;
    width:100%;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    border-radius:25px;
    padding:40px;
    display:flex;
    gap:40px;
    box-shadow:0 25px 60px rgba(0,0,0,0.4);
    animation:fadeIn 0.6s ease;
}

/* COVER */
.cover{
    flex:1;
}

.cover img{
    width:100%;
    border-radius:20px;
    box-shadow:0 20px 40px rgba(0,0,0,0.6);
    transition:0.4s;
}

.cover img:hover{
    transform:scale(1.05);
}

/* DETAIL */
.detail{
    flex:1.2;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.detail h2{
    font-size:32px;
    font-weight:700;
    margin-bottom:20px;
    line-height:1.3;
}

.info{
    margin-bottom:25px;
}

.info p{
    margin-bottom:10px;
    font-size:15px;
    color:#e2e8f0;
}

.badge{
    display:inline-block;
    background:#10b981;
    padding:6px 14px;
    border-radius:20px;
    font-size:13px;
    margin-top:10px;
}

.badge.habis{
    background:#ef4444;
}

.badge.sedikit{
    background:#f59e0b;
}

/* BUTTON AREA */
.actions{
    margin-top:30px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.btn{
    padding:12px 22px;
    border:none;
    border-radius:30px;
    font-size:14px;
    cursor:pointer;
    transition:0.3s;
    font-weight:600;
}

.btn-pinjam{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    box-shadow:0 10px 25px rgba(37,99,235,0.5);
}

.btn-pinjam:hover{
    transform:translateY(-3px);
    box-shadow:0 15px 30px rgba(37,99,235,0.7);
}

.btn-back{
    background:rgba(255,255,255,0.15);
    color:white;
}

.btn-back:hover{
    background:rgba(255,255,255,0.25);
}

/* ANIMATION */
@keyframes fadeIn{
    from{
        opacity:0;
        transform:translateY(20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* ALERT */
.alert{
    position:fixed;
    top:20px;
    right:20px;
    padding:15px 25px;
    border-radius:10px;
    font-size:14px;
    z-index:1000;
    animation:slideIn 0.3s ease;
}

.alert-success{
    background:#10b981;
    color:white;
}

.alert-error{
    background:#ef4444;
    color:white;
}

@keyframes slideIn{
    from{
        transform:translateX(400px);
        opacity:0;
    }
    to{
        transform:translateX(0);
        opacity:1;
    }
}

/* RESPONSIVE */
@media(max-width:768px){
    .container{
        flex-direction:column;
    }
}
</style>
</head>
<body>

@if(session('success'))
    <div class="alert alert-success">
        ✅ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        ❌ {{ session('error') }}
    </div>
@endif

<div class="container">

    <div class="cover">
        @if($buku->cover)
            <img src="{{ asset('storage/' . $buku->cover) }}">
        @else
            <img src="https://via.placeholder.com/400x600?text=Buku">
        @endif
    </div>

    <div class="detail">
        <div>
            <h2>{{ $buku->judul }}</h2>

            <div class="info">
                <p><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                <p><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
                <p><strong>Kategori:</strong> {{ $buku->kategori }}</p>
                <p><strong>Tahun:</strong> {{ $buku->tahun }}</p>

                @if($buku->stok == 0)
                    <span class="badge habis">
                        Stok Habis
                    </span>
                @elseif($buku->stok <= 3)
                    <span class="badge sedikit">
                        Stok tersedia: {{ $buku->stok }} (Terbatas)
                    </span>
                @else
                    <span class="badge">
                        Stok tersedia: {{ $buku->stok }}
                    </span>
                @endif
            </div>
        </div>

        <div class="actions">

            {{-- BUTTON PINJAM --}}
            <form action="{{ route('user.peminjaman.store', $buku->id) }}" method="POST" style="width:100%;">
                @csrf
            
                <div style="display:flex; flex-direction:column; gap:15px; max-width:350px;">
            
                    <!-- Nama User (Otomatis dari login) -->
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Nama Peminjam</label>
                        <input type="text" 
                               value="{{ session('nama', 'Guest') }}" 
                               readonly
                               style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.1); color:white;">
                    </div>

                    <!-- Email User (Otomatis dari login) -->
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Email</label>
                        <input type="text" 
                               value="{{ session('email', 'guest@example.com') }}" 
                               readonly
                               style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.1); color:white;">
                    </div>
            
                    <!-- Nomor Telepon -->
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Nomor Telepon</label>
                        <input type="text" 
                               name="no_telepon"
                               placeholder="Masukkan nomor telepon"
                               required
                               style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.1); color:white;">
                    </div>
            
                    <!-- Tanggal Pinjam -->
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Tanggal Pinjam</label>
                        <input type="date" 
                               name="tanggal_pinjam"
                               min="{{ date('Y-m-d') }}"
                               required
                               style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.1); color:white;">
                    </div>
            
                    <!-- Tanggal Kembali -->
                    <div>
                        <label style="display:block; margin-bottom:5px; font-size:13px;">Tanggal Kembali</label>
                        <input type="date"
                               name="tanggal_kembali"
                               min="{{ date('Y-m-d') }}"
                               required
                               style="width:100%; padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.2); background:rgba(255,255,255,0.1); color:white;">
                    </div>

                    @if($buku->stok > 0)
                        <button type="submit" class="btn btn-pinjam">
                            📖 Pinjam Buku
                        </button>
                    @else
                        <button type="button" class="btn" style="background:#ef4444; color:white; cursor:not-allowed;" disabled>
                            Stok Habis
                        </button>
                    @endif
            
                </div>
            </form>

            {{-- BUTTON ULASAN - Hanya muncul jika pernah pinjam dan belum ulasan --}}
            @if($pernahPinjam && !$sudahUlasan)
                <a href="{{ route('user.ulasan.create', $buku->id) }}" class="btn" style="background:linear-gradient(135deg,#f59e0b,#d97706); color:white; box-shadow:0 10px 25px rgba(245,158,11,0.5);">
                    ⭐ Tulis Ulasan
                </a>
            @elseif($sudahUlasan)
                <button type="button" class="btn" style="background:rgba(255,255,255,0.15); color:white; cursor:not-allowed;" disabled>
                    ✓ Sudah Diulas
                </button>
            @elseif(!$pernahPinjam)
                <button type="button" class="btn" style="background:rgba(255,255,255,0.1); color:rgba(255,255,255,0.5); cursor:not-allowed;" disabled title="Anda harus meminjam buku ini terlebih dahulu untuk memberi ulasan">
                    ⭐ Tulis Ulasan (Pinjam Dulu)
                </button>
            @endif

            <a href="{{ route('user.dashboard') }}">
                <button class="btn btn-back">
                    ← Kembali
                </button>
            </a>

        </div>
    </div>

</div>

<script>
// Auto hide alert after 3 seconds
setTimeout(function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 500);
    });
}, 3000);
</script>

</body>
</html>
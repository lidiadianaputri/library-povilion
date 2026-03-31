<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Ulasan</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<script>
// Only restore scroll if there was an action (not on first visit)
const scrollKey = 'scroll_' + window.location.pathname;
const actionKey = 'action_' + window.location.pathname;
if (sessionStorage.getItem(actionKey) === 'true') {
    const savedScroll = sessionStorage.getItem(scrollKey);
    if (savedScroll) {
        window.scrollTo(0, parseInt(savedScroll));
    }
}
</script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #87CEEB;
}

/* ==================== MAIN ==================== */
.main {
    margin-left: 270px;
    padding: 30px;
    min-height: 100vh;
    position: relative;
    z-index: 1;
}

/* ==================== HEADER ==================== */
.page-title {
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    color: white;
    padding: 20px 25px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    margin-bottom: 25px;
    font-size: 22px;
    font-weight: 600;
}

/* ==================== ALERT ==================== */
.alert {
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #6ee7b7;
}

/* ==================== CARD ==================== */
.card-box {
    background: white;
    border-radius: 18px;
    padding: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
}

/* ==================== TABLE ==================== */
.table {
    width: 100%;
    border-collapse: collapse;
}

.table thead {
    background: linear-gradient(135deg, #1e3a8a, #1e40af);
    color: white;
}

.table th {
    padding: 12px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
}

.table td {
    padding: 12px;
    font-size: 13px;
    border-bottom: 1px solid #eee;
    color: #444;
    vertical-align: top;
}

.table tbody tr:hover {
    background: #f4f7ff;
}

/* ==================== USER INFO ==================== */
.user-info {
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.user-name {
    font-weight: 600;
    color: #1e3c72;
}

.user-email {
    font-size: 11px;
    color: #64748b;
}

/* ==================== BOOK INFO ==================== */
.book-info {
    display: flex;
    align-items: center;
    gap: 10px;
}

.book-cover-mini {
    width: 40px;
    height: 55px;
    border-radius: 6px;
    object-fit: cover;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.book-details {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.book-title-mini {
    font-weight: 600;
    color: #1e3c72;
    font-size: 13px;
}

.book-author-mini {
    font-size: 11px;
    color: #64748b;
}

/* ==================== RATING ==================== */
.rating {
    display: flex;
    gap: 2px;
    margin-bottom: 5px;
}

.star {
    color: #fbbf24;
    font-size: 18px;
}

.star.empty {
    color: #d1d5db;
}

/* ==================== REVIEW TEXT ==================== */
.review-text {
    color: #475569;
    line-height: 1.5;
    max-width: 400px;
}

/* ==================== BUTTON ==================== */
.btn-hapus {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 12px;
    transition: 0.3s;
}

.btn-hapus:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(231, 76, 60, 0.3);
}

/* ==================== EMPTY STATE ==================== */
.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #94a3b8;
}

.empty-icon {
    font-size: 48px;
    margin-bottom: 10px;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 768px) {
    .main {
        margin-left: 0;
        padding: 20px;
    }
    
    .page-title {
        font-size: 18px;
        padding: 15px 20px;
    }
    
    .table {
        font-size: 12px;
    }
    
    .book-info {
        flex-direction: column;
        align-items: flex-start;
    }
}

</style>

</head>

<body>

@include('components.clouds')
@include('components.sidebar')

<div class="main">

    <div class="page-title">
        ⭐ Data Ulasan Pengguna
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="card-box">

        <table class="table">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="180">Pengguna</th>
                    <th width="200">Buku</th>
                    <th>Ulasan</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($ulasan as $key => $u)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    
                    <td>
                        <div class="user-info">
                            <span class="user-name">{{ $u->user->name ?? $u->nama ?? 'User Dihapus' }}</span>
                            <span class="user-email">{{ $u->user->email ?? '-' }}</span>
                        </div>
                    </td>
                    
                    <td>
                        <div class="book-info">
                            @if($u->buku && $u->buku->cover)
                                <img src="{{ asset('storage/' . $u->buku->cover) }}" class="book-cover-mini" alt="Cover">
                            @else
                                <img src="https://via.placeholder.com/40x55/1e3c72/ffffff?text=?" class="book-cover-mini" alt="Cover">
                            @endif
                            
                            <div class="book-details">
                                <div class="book-title-mini">{{ $u->buku->judul ?? 'Buku Dihapus' }}</div>
                                <div class="book-author-mini">{{ $u->buku->penulis ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    
                    <td>
                        <div class="rating">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="star {{ $i <= $u->rating ? '' : 'empty' }}">★</span>
                            @endfor
                        </div>
                        <div class="review-text">{{ $u->pesan }}</div>
                    </td>
                    
                    <td>
                        <form action="{{ route('admin.ulasan.delete', $u->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-icon">📝</div>
                            <p>Belum ada ulasan pengguna</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>

        </table>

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

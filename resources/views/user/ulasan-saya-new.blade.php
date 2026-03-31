@extends('user.layouts.app')

@section('title', 'Ulasan Saya')
@section('menu-ulasan', 'active')

@section('extra-css')
<style>
.card{
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    margin-bottom:20px;
}

.card-header{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    margin-bottom:20px;
    padding-bottom:15px;
    border-bottom:2px solid #f1f5f9;
}

.book-info-header{
    display:flex;
    gap:15px;
    align-items:center;
    flex:1;
}

.book-cover-small{
    width:80px;
    height:110px;
    border-radius:10px;
    object-fit:cover;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.book-details{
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

.rating-display{
    display:flex;
    gap:5px;
    margin-top:8px;
    align-items:center;
}

.card-actions{
    display:flex;
    gap:8px;
}

.btn-edit{
    background:#3b82f6;
    color:white;
}

.btn-edit:hover{
    background:#2563eb;
}

.btn-delete{
    background:#ef4444;
    color:white;
}

.btn-delete:hover{
    background:#dc2626;
}

.ulasan-content{
    background:#f8fafc;
    padding:20px;
    border-radius:10px;
    margin-bottom:15px;
}

.ulasan-text{
    color:#475569;
    line-height:1.6;
    font-size:14px;
}

.ulasan-meta{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:12px;
    color:#94a3b8;
}

.btn-add{
    background:linear-gradient(135deg,#667eea,#764ba2);
    color:white;
    padding:12px 24px;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    margin-top:15px;
    font-weight:600;
}

.btn-add:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(102,126,234,0.4);
}
</style>
@endsection

@section('content')
<div class="page-title">⭐ Ulasan Saya</div>

@forelse($ulasan as $item)
    <div class="card">
        <div class="card-header">
            <div class="book-info-header">
                @if($item->buku->cover)
                    <img src="{{ asset('storage/' . $item->buku->cover) }}" class="book-cover-small">
                @else
                    <img src="https://via.placeholder.com/80x110?text=Buku" class="book-cover-small">
                @endif

                <div class="book-details">
                    <div class="book-title">{{ $item->buku->judul }}</div>
                    <div class="book-author">{{ $item->buku->penulis }}</div>
                    
                    <div class="rating-display">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star {{ $i <= $item->rating ? '' : 'empty' }}">⭐</span>
                        @endfor
                        <span style="margin-left:8px; color:#64748b; font-size:14px;">
                            ({{ $item->rating }}/5)
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-actions">
                <a href="{{ route('user.ulasan.edit', $item->id) }}" class="btn btn-edit">
                    ✏️ Edit
                </a>
                <form action="{{ route('user.ulasan.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete">
                        🗑️ Hapus
                    </button>
                </form>
            </div>
        </div>

        <div class="ulasan-content">
            <div class="ulasan-text">{{ $item->pesan }}</div>
        </div>

        <div class="ulasan-meta">
            <span>Diulas pada: {{ $item->created_at->format('d M Y H:i') }}</span>
            @if($item->updated_at != $item->created_at)
                <span>Diperbarui: {{ $item->updated_at->format('d M Y H:i') }}</span>
            @endif
        </div>
    </div>
@empty
    <div class="section">
        <div class="empty-state">
            <div class="empty-icon">⭐</div>
            <p>Belum ada ulasan</p>
            <p style="font-size:13px; margin-top:10px;">Berikan ulasan untuk buku yang sudah Anda baca</p>
            <a href="{{ route('user.dashboard') }}" class="btn-add">
                📚 Lihat Buku
            </a>
        </div>
    </div>
@endforelse
@endsection

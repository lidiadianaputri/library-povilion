<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Peminjam - Admin Pavilion</title>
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
    position:relative;
    z-index:1;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.header-left h1{
    font-size:28px;
    color:#1e293b;
    margin-bottom:5px;
}

.header-left p{
    font-size:14px;
    color:#64748b;
}

.stats{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    padding:12px 20px;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
}

.card{
    background:white;
    padding:0;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    overflow:hidden;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:linear-gradient(135deg,#1e3a8a,#1e40af);
}

th{
    padding:18px 20px;
    text-align:left;
    color:white;
    font-weight:600;
    font-size:13px;
    text-transform:uppercase;
    letter-spacing:0.5px;
}

td{
    padding:20px;
    border-bottom:1px solid #f1f5f9;
    color:#475569;
    vertical-align:middle;
}

tbody tr{
    transition:0.2s;
}

tbody tr:hover{
    background:#f8fafc;
}

tbody tr:last-child td{
    border-bottom:none;
}

.user-info{
    display:flex;
    align-items:center;
    gap:15px;
}

.user-avatar{
    width:50px;
    height:50px;
    border-radius:50%;
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-weight:700;
    font-size:18px;
    flex-shrink:0;
}

.user-details{
    display:flex;
    flex-direction:column;
    gap:4px;
}

.user-name{
    font-weight:600;
    color:#1e293b;
    font-size:15px;
}

.user-email{
    font-size:13px;
    color:#64748b;
}

.phone-number{
    font-size:14px;
    color:#475569;
    font-weight:500;
}

.no-phone{
    font-size:14px;
    color:#94a3b8;
    font-style:italic;
}

.badge{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:8px 16px;
    border-radius:20px;
    font-size:13px;
    font-weight:600;
}

.badge-peminjam{
    background:#dbeafe;
    color:#1e40af;
}

.date-text{
    font-size:14px;
    color:#475569;
    font-weight:500;
}

.empty-state{
    text-align:center;
    padding:60px 20px;
    color:#94a3b8;
}

.empty-state-icon{
    font-size:64px;
    margin-bottom:15px;
}

.no-column{
    text-align:center;
    font-weight:600;
    color:#1e293b;
    font-size:15px;
}

</style>
</head>
<body>

@include('components.clouds')
@include('components.sidebar')

<div class="content">

    <div class="header">
        <div class="header-left">
            <h1>👤 Data Peminjam</h1>
            <p>Daftar anggota perpustakaan yang terdaftar</p>
        </div>
        <div class="stats">
            📊 Total: <strong>{{ $users->count() }}</strong>
        </div>
    </div>

    <div class="card">
        @if(session('success'))
            <div style="padding:14px 20px; background:#d1fae5; color:#065f46; border-left:4px solid #10b981;">
                ✓ {{ session('success') }}
            </div>
        @endif
        <table>
            <thead>
                <tr>
                    <th style="width:80px; text-align:center;">No</th>
                    <th style="width:40%;">Peminjam</th>
                    <th style="width:20%;">No Telepon</th>
                    <th style="width:20%;">Bergabung</th>
                    <th style="width:10%; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="no-column">{{ $loop->iteration }}</td>
                    <td>
                        <div class="user-info">
                            <div class="user-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="user-details">
                                <span class="user-name">{{ $user->name }}</span>
                                <span class="user-email">{{ $user->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($user->telepon)
                            <span class="phone-number">{{ $user->telepon }}</span>
                        @else
                            <span class="no-phone">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="date-text">{{ $user->created_at->format('d M Y') }}</span>
                    </td>
                    <td style="text-align:center;">
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:linear-gradient(135deg,#ef4444,#dc2626); color:white; border:none; padding:8px 16px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer;">
                                🗑️ Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p>Belum ada data peminjam</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>

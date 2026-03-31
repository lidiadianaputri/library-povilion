<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Petugas - Admin Pavilion</title>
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

.header-right{
    display:flex;
    gap:15px;
    align-items:center;
}

.stats{
    background:linear-gradient(135deg,#3b82f6,#2563eb);
    color:white;
    padding:12px 20px;
    border-radius:12px;
    font-size:14px;
    font-weight:600;
}

.btn-add{
    background:linear-gradient(135deg,#10b981,#059669);
    color:white;
    padding:12px 24px;
    border-radius:10px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
    display:inline-block;
}

.btn-add:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(16,185,129,0.4);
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

.login-info{
    display:flex;
    flex-direction:column;
    gap:6px;
}

.login-date{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:13px;
    color:#1e293b;
}

.login-time{
    display:flex;
    align-items:center;
    gap:6px;
    font-size:13px;
    color:#64748b;
}

.no-login{
    font-size:13px;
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

.badge-petugas{
    background:#dbeafe;
    color:#1e40af;
}

.date-text{
    font-size:14px;
    color:#475569;
    font-weight:500;
}

.action-buttons{
    display:flex;
    gap:8px;
}

.btn-edit{
    background:#3b82f6;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    cursor:pointer;
    font-size:13px;
    font-weight:600;
    transition:0.2s;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    gap:6px;
}

.btn-edit:hover{
    background:#2563eb;
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(59,130,246,0.3);
}

.btn-delete{
    background:#ef4444;
    color:white;
    border:none;
    padding:10px 18px;
    border-radius:8px;
    cursor:pointer;
    font-size:13px;
    font-weight:600;
    transition:0.2s;
}

.btn-delete:hover{
    background:#dc2626;
    transform:translateY(-2px);
    box-shadow:0 4px 12px rgba(239,68,68,0.3);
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

.alert{
    padding:15px 20px;
    border-radius:10px;
    margin-bottom:20px;
    font-size:14px;
    display:flex;
    align-items:center;
    gap:10px;
}

.alert-success{
    background:#d1fae5;
    color:#065f46;
    border:1px solid #6ee7b7;
}

.alert-error{
    background:#fee2e2;
    color:#991b1b;
    border:1px solid #fca5a5;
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
            <h1>👥 Data Petugas</h1>
            <p>Kelola data petugas perpustakaan</p>
        </div>
        <div class="header-right">
            <div class="stats">
                📊 Total: <strong>{{ $petugas->count() }}</strong>
            </div>
            <a href="{{ route('petugas.create') }}" class="btn-add">
                ➕ Tambah Petugas
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <span>❌</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th style="width:80px; text-align:center;">No</th>
                    <th style="width:35%;">Petugas</th>
                    <th style="width:25%;">Login Terakhir</th>
                    <th style="width:15%;">Role</th>
                    <th style="width:15%;">Bergabung</th>
                    <th style="width:200px; text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($petugas as $p)
                <tr>
                    <td class="no-column">{{ $loop->iteration }}</td>
                    <td>
                        <div class="user-info">
                            <div class="user-avatar">
                                {{ strtoupper(substr($p->name, 0, 1)) }}
                            </div>
                            <div class="user-details">
                                <span class="user-name">{{ $p->name }}</span>
                                <span class="user-email">{{ $p->email }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($p->last_login_at)
                            <div class="login-info">
                                <div class="login-date">
                                    <span>📅</span>
                                    <span>{{ \Carbon\Carbon::parse($p->last_login_at)->format('d M Y') }}</span>
                                </div>
                                <div class="login-time">
                                    <span>🕐</span>
                                    <span>{{ \Carbon\Carbon::parse($p->last_login_at)->format('H:i') }} WIB</span>
                                </div>
                            </div>
                        @else
                            <div class="no-login">Belum pernah login</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-petugas">
                            👤 Petugas
                        </span>
                    </td>
                    <td>
                        <span class="date-text">{{ $p->created_at->format('d M Y') }}</span>
                    </td>
                    <td>
                        <div class="action-buttons" style="justify-content:center;">
                            <a href="{{ route('petugas.edit', $p->id) }}" class="btn-edit">
                                <span>✏️</span>
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('petugas.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus petugas ini?')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p>Belum ada data petugas</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<script>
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

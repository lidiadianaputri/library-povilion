<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Poppins',sans-serif;
    }
    
    /* SIDEBAR CONTAINER */
    .sidebar{
        width:280px;
        height:100vh;
        position:fixed;
        left:0;
        top:0;
        background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
        color:white;
        display:flex;
        flex-direction:column;
        box-shadow:4px 0 20px rgba(0,0,0,0.15);
        z-index:100;
    }
    
    /* LOGO */
    .sidebar-header{
        padding:30px 20px;
        text-align:center;
        border-bottom:1px solid rgba(255,255,255,0.1);
        background:rgba(0,0,0,0.1);
    }
    
    .sidebar-logo{
        font-size:48px;
        margin-bottom:10px;
        animation:pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse{
        0%,100%{transform:scale(1);}
        50%{transform:scale(1.05);}
    }
    
    .sidebar-title{
        font-size:22px;
        font-weight:700;
        letter-spacing:0.5px;
        margin-bottom:5px;
        text-shadow:2px 2px 4px rgba(0,0,0,0.2);
    }
    
    .sidebar-subtitle{
        font-size:12px;
        font-weight:400;
        opacity:0.8;
        text-transform:uppercase;
        letter-spacing:1px;
    }
    
    /* MENU AREA (SCROLLABLE) */
    .sidebar-menu{
        flex:1;
        overflow-y:auto;
        padding:25px 15px;
    }
    
    /* Custom Scrollbar */
    .sidebar-menu::-webkit-scrollbar{
        width:6px;
    }
    
    .sidebar-menu::-webkit-scrollbar-track{
        background:rgba(255,255,255,0.05);
    }
    
    .sidebar-menu::-webkit-scrollbar-thumb{
        background:rgba(255,255,255,0.2);
        border-radius:3px;
    }
    
    /* MENU LINK */
    .menu{
        display:flex;
        flex-direction:column;
        gap:8px;
    }
    
    .sidebar a{
        display:flex;
        align-items:center;
        gap:15px;
        text-decoration:none;
        color:white;
        padding:14px 18px;
        border-radius:12px;
        font-size:15px;
        font-weight:500;
        transition:all 0.3s ease;
        position:relative;
    }
    
    .sidebar a::before{
        content:'';
        position:absolute;
        left:0;
        top:0;
        width:4px;
        height:100%;
        background:white;
        transform:scaleY(0);
        transition:transform 0.3s ease;
    }
    
    .sidebar a:hover::before,
    .sidebar a.active::before{
        transform:scaleY(1);
    }
    
    /* Hover Effect */
    .sidebar a:hover{
        background:rgba(255,255,255,0.15);
        transform:translateX(5px);
        box-shadow:0 4px 12px rgba(0,0,0,0.1);
    }
    
    /* Active */
    .sidebar a.active{
        background:rgba(255,255,255,0.2);
        font-weight:600;
        box-shadow:0 4px 12px rgba(0,0,0,0.15);
    }
    
    .sidebar a span:first-child{
        font-size:20px;
        width:24px;
        text-align:center;
    }
    
    /* LOGOUT */
    .sidebar-footer{
        padding:20px 15px;
        border-top:1px solid rgba(255,255,255,0.1);
        background:rgba(0,0,0,0.1);
    }
    
    .logout{
        display:flex;
        align-items:center;
        justify-content:center;
        gap:12px;
        width:100%;
        padding:14px;
        background:linear-gradient(135deg,#ef4444,#dc2626);
        color:white;
        text-decoration:none;
        border-radius:12px;
        font-weight:600;
        font-size:15px;
        transition:all 0.3s ease;
        box-shadow:0 4px 12px rgba(239,68,68,0.3);
    }
    
    .logout:hover{
        background:linear-gradient(135deg,#dc2626,#b91c1c);
        transform:translateY(-2px);
        box-shadow:0 6px 16px rgba(239,68,68,0.4);
    }
    
    .logout span:first-child{
        font-size:20px;
    }
    
    /* RESPONSIVE */
    @media(max-width:768px){
        .sidebar{
            width:70px;
        }
        .sidebar-title,
        .sidebar-subtitle{
            display:none;
        }
    }
</style>

<div class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">📚</div>
        <div class="sidebar-title">Pavilion Library</div>
        <div class="sidebar-subtitle">
            @if(session('role') == 'petugas')
                Petugas Panel
            @elseif(session('role') == 'admin')
                Admin Panel
            @else
                User Panel
            @endif
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="menu">
            @php
                $userRole = session('role', 'guest');
            @endphp
            
            @if($userRole === 'petugas')
                {{-- SIDEBAR PETUGAS --}}
                <a href="{{ route('petugas.buku.index') }}" class="{{ request()->routeIs('petugas.buku.*') || request()->routeIs('buku.*') ? 'active' : '' }}">
                    <span>📚</span>
                    <span>Kelola Buku</span>
                </a>
                <a href="{{ route('petugas.kategori.index') }}" class="{{ request()->routeIs('petugas.kategori.*') || request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <span>📂</span>
                    <span>Kelola Kategori</span>
                </a>
                <a href="{{ route('petugas.peminjaman.index') }}" class="{{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}">
                    <span>📖</span>
                    <span>Peminjaman</span>
                </a>
                <a href="{{ route('petugas.laporan.index') }}" class="{{ request()->routeIs('petugas.laporan.*') ? 'active' : '' }}">
                    <span>📊</span>
                    <span>Laporan</span>
                </a>
            @else
                {{-- SIDEBAR ADMIN --}}
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span>🏠</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <span>📂</span>
                    <span>Kategori Buku</span>
                </a>
                <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
                    <span>📖</span>
                    <span>Data Buku</span>
                </a>
                <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                    <span>📦</span>
                    <span>Peminjaman Buku</span>
                </a>
                <a href="{{ route('auth.ulasan_admin') }}" class="{{ request()->routeIs('auth.ulasan_admin') ? 'active' : '' }}">
                    <span>⭐</span>
                    <span>Ulasan Buku</span>
                </a>
                <a href="{{ route('user.index') }}" class="{{ request()->routeIs('user.*') ? 'active' : '' }}">
                    <span>👤</span>
                    <span>Data Peminjam</span>
                </a>
                <a href="{{ route('petugas.index') }}" class="{{ request()->routeIs('petugas.index') ? 'active' : '' }}">
                    <span>👥</span>
                    <span>Data Petugas</span>
                </a>
                <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                    <span>🖨️</span>
                    <span>Laporan</span>
                </a>
            @endif
        </div>
    </div>

    <div class="sidebar-footer">
        <a href="/logout" class="logout">
            <span>🚪</span>
            <span>Logout</span>
        </a>
    </div>
</div>

<script>
// Preserve scroll position only for same-page actions (delete, edit, etc)
(function() {
    const currentPage = window.location.pathname;
    const scrollKey = 'scroll_' + currentPage;
    const actionKey = 'action_' + currentPage;
    
    // Only restore scroll if there was an action on this page
    const hadAction = sessionStorage.getItem(actionKey);
    if (hadAction === 'true') {
        const savedScroll = sessionStorage.getItem(scrollKey);
        if (savedScroll) {
            window.scrollTo(0, parseInt(savedScroll));
        }
        // Clear action flag after restore
        sessionStorage.removeItem(actionKey);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        // Save scroll only on form submit (delete, update, etc)
        document.querySelectorAll('form').forEach(function(form) {
            form.addEventListener('submit', function() {
                sessionStorage.setItem(scrollKey, window.scrollY);
                sessionStorage.setItem(actionKey, 'true');
            });
        });
        
        // Don't save scroll on sidebar link clicks
        document.querySelectorAll('.sidebar a').forEach(function(link) {
            link.addEventListener('click', function() {
                // Clear scroll data when navigating to different page
                if (!this.href.includes('logout')) {
                    const targetPath = new URL(this.href).pathname;
                    if (targetPath !== currentPage) {
                        sessionStorage.removeItem('scroll_' + targetPath);
                        sessionStorage.removeItem('action_' + targetPath);
                    }
                }
            });
        });
    });
})();
</script>
    
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>@yield('title', 'Dashboard') - Pavilion</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ==================== RESET & BASE ==================== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

body {
    background: #87CEEB;
    min-height: 100vh;
    position: relative;
    overflow-x: hidden;
}

/* ==================== NAVBAR ==================== */
.navbar {
    background: #1e3a8a;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 1000;
    position: relative;
}

.navbar-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 70px;
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    color: white;
}

.brand-icon {
    width: 45px;
    height: 45px;
    background: #fbbf24;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
}

.brand-text {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: 0.5px;
}

.navbar-menu {
    display: flex;
    align-items: center;
    gap: 5px;
}

.nav-item {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 500;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-item:hover {
    background: rgba(255, 255, 255, 0.15);
    color: white;
}

.nav-item.active {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    font-weight: 600;
}

.navbar-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.search-box {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.15);
    padding: 8px 16px;
    border-radius: 25px;
    width: 300px;
    transition: all 0.3s ease;
}

.search-box:focus-within {
    background: rgba(255, 255, 255, 0.25);
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
}

.search-box input {
    border: none;
    background: transparent;
    outline: none;
    width: 100%;
    margin-left: 10px;
    font-size: 14px;
    color: white;
}

.search-box input::placeholder {
    color: rgba(255, 255, 255, 0.7);
}

.notification-icon,
.profile-icon {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 18px;
    transition: all 0.3s ease;
    color: white;
}

.notification-icon:hover,
.profile-icon:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-2px);
}

.logout-btn {
    background: #ef4444;
    color: white;
    padding: 10px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
}

.logout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    background: #dc2626;
}

/* ==================== MAIN CONTENT ==================== */
.main-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px 40px;
    position: relative;
    z-index: 1;
}

/* Remove page-title as it's now in hero section */

/* ==================== ALERT ==================== */
.alert {
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.alert-success {
    background: #d1fae5;
    color: #065f46;
    border: 1px solid #6ee7b7;
}

.alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}

.alert-info {
    background: #dbeafe;
    color: #1e40af;
    border: 1px solid #93c5fd;
}

/* ==================== SECTION ==================== */
.section {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    margin-bottom: 25px;
}

.section-title {
    font-size: 18px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

/* ==================== TABLE ==================== */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}

th {
    padding: 12px;
    text-align: left;
    font-size: 13px;
    font-weight: 700;
    color: white;
    text-transform: uppercase;
}

td {
    padding: 15px 12px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
    color: #475569;
}

tbody tr {
    transition: all 0.2s ease;
}

tbody tr:hover {
    background: #f8fafc;
    transform: scale(1.01);
}

/* ==================== STATUS BADGES ==================== */
.badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.badge-success {
    background: #10b981;
    color: white;
}

.badge-primary {
    background: #3b82f6;
    color: white;
}

.badge-danger {
    background: #ef4444;
    color: white;
}

.badge-warning {
    background: #f59e0b;
    color: white;
}

/* ==================== RATING STARS ==================== */
.rating {
    display: flex;
    gap: 3px;
}

.star {
    color: #fbbf24;
    font-size: 16px;
    filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.1));
}

.star.empty {
    color: #e5e7eb;
}

/* ==================== BUTTON ==================== */
.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.btn-primary {
    background: #3b82f6;
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    background: #2563eb;
}

.btn-success {
    background: #10b981;
    color: white;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    background: #059669;
}

.btn-warning {
    background: #f59e0b;
    color: white;
}

.btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    background: #d97706;
}

.btn-danger {
    background: #ef4444;
    color: white;
}

.btn-danger:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    background: #dc2626;
}

/* ==================== EMPTY STATE ==================== */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #94a3b8;
}

.empty-icon {
    font-size: 64px;
    margin-bottom: 15px;
    opacity: 0.5;
}

/* ==================== RESPONSIVE ==================== */
@media (max-width: 1024px) {
    .navbar-container {
        padding: 0 20px;
    }
    
    .main-content {
        padding: 20px;
    }
    
    .search-box {
        width: 200px;
    }
}

@media (max-width: 768px) {
    .navbar-container {
        flex-wrap: wrap;
        height: auto;
        padding: 15px 20px;
    }
    
    .navbar-menu {
        order: 3;
        width: 100%;
        margin-top: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .search-box {
        display: none;
    }
    
    .page-title {
        font-size: 22px;
        padding: 15px 20px;
    }
}

@yield('extra-css')
</style>
</head>
<body>

@include('components.clouds')

<!-- ==================== NAVBAR ==================== -->
<nav class="navbar">
    <div class="navbar-container">
        <a href="{{ route('user.dashboard') }}" class="navbar-brand">
            <div class="brand-icon">📚</div>
            <div class="brand-text">Pavilion</div>
        </a>

        <div class="navbar-menu">
            <a href="{{ route('user.dashboard') }}" class="nav-item @yield('menu-dashboard')">
                <span>🏠</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('user.riwayat') }}" class="nav-item @yield('menu-riwayat')">
                <span>📦</span>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('user.ulasan.index') }}" class="nav-item @yield('menu-ulasan')">
                <span>📖</span>
                <span>Ulasan</span>
            </a>
        </div>

        <div class="navbar-actions">
            <div class="search-box">
                <span>🔍</span>
                <input type="text" placeholder="Cari buku...">
            </div>
            <div class="notification-icon">🔔</div>
            <div class="profile-icon">👤</div>
            <a href="/logout" class="logout-btn">
                <span>🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>
</nav>

<!-- ==================== MAIN CONTENT ==================== -->
<div class="main-content">
    @if(session('success'))
    <div class="alert alert-success">
        ✓ {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        ✗ {{ session('error') }}
    </div>
    @endif

    @if(session('info'))
    <div class="alert alert-info">
        ℹ {{ session('info') }}
    </div>
    @endif

    @yield('content')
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

@yield('extra-js')
</script>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Nama Perusahaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="admin-body">

    <div class="admin-wrapper">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="logo">ADMIN PANEL</a>
            </div>
            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-item active">Dashboard</a>
                <a href="#" class="menu-item">Kelola Berita</a>
                <a href="#" class="menu-item">Kelola Announcement</a>
                <a href="#" class="menu-item">Kelola Majalah</a>
                <a href="#" class="menu-item">Tata Letak</a>
                <hr class="menu-divider">
                <a href="{{ route('posts.index') }}" class="menu-item" target="_blank">Lihat Situs Publik</a>
                <a href="#" class="menu-item" onclick="event.preventDefault(); document.getElementById('logout-form-admin').submit();">
                    Logout
                </a>
                <form id="logout-form-admin" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </nav>
        </aside>

        <main class="admin-content">
            <header class="admin-header">
                <h2>@yield('title', 'Dashboard')</h2>
                <span>Selamat datang, {{ Auth::user()->name }}</span>
            </header>
            <div class="content-area">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>
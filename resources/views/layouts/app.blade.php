<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Nama Perusahaan Anda')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="{{ route('posts.index') }}" class="logo">NAMA PERUSAHAAN</a>
            <nav>
                <a href="{{ route('posts.index') }}">Beranda</a>
                <a href="{{ route('posts.list') }}">Berita</a>
                <a href="{{ route('announcement.index') }}">Announcement</a>
                <a href="{{ route('magazine.index') }}">Majalah</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-public').submit();">Logout</a>
                    <form id="logout-form-public" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                @endauth
            </nav>
        </div>
    </header>

    @if (Route::currentRouteName() == 'posts.index')
    <section class="hero-section">
        <div class="hero-content">
            <h1>Berita & Informasi</h1>
            <p>Update terkini dari perusahaan kami.</p>
        </div>
    </section>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h4>Tentang Kami</h4>
                    <p>Deskripsi singkat tentang perusahaan Anda, misi, dan visi untuk memberikan konteks kepada pengunjung.</p>
                </div>
                <div class="footer-column">
                    <h4>Tautan Cepat</h4>
                    <ul>
                        <li><a href="{{ route('posts.index') }}">Beranda</a></li>
                        <li><a href="{{ route('posts.list') }}">Berita</a></li>
                        <li><a href="{{ route('announcement.index') }}">Announcement</a></li>
                        <li><a href="{{ route('magazine.index') }}">Majalah</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h4>Hubungi Kami</h4>
                    <p>
                        Jalan Jenderal Sudirman Kav. 52-53<br>
                        Jakarta Selatan, Indonesia<br>
                        Email: kontak@perusahaan.com
                    </p>
                </div>
            </div>
            <div class="footer-bottom">
                @guest
                    <p>Hak Cipta <a href="{{ route('login') }}" title="Admin Login" class="admin-login-link">&copy;</a> {{ date('Y') }} Nama Perusahaan Anda. All Rights Reserved.</p>
                @else
                    <p>Hak Cipta &copy; {{ date('Y') }} Nama Perusahaan Anda. All Rights Reserved.</p>
                @endguest
            </div>
        </div>
    </footer>
    <script>
        const header = document.querySelector('.site-header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
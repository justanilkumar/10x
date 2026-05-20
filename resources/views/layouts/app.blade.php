<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>10X Knowledge Platform | @yield('title', 'Learn')</title>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <!-- Load FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body data-theme="dark">
    <!-- Navbar -->
    <nav class="navbar">
        <a href="/" class="nav-brand"><i class="fa-solid fa-graduation-cap" style="color: var(--accent-primary); margin-right: 5px;"></i>10X <span style="font-weight: 300;">Knowledge</span></a>
        <ul class="nav-links">
            <li><a href="{{ route('cpp') }}" class="{{ request()->routeIs('cpp') ? 'active' : '' }}">C++</a></li>
            <li><a href="{{ route('java') }}" class="{{ request()->routeIs('java') ? 'active' : '' }}">Java</a></li>
            <li><a href="{{ route('c') }}" class="{{ request()->routeIs('c') ? 'active' : '' }}">C</a></li>
            <li><a href="{{ route('php') }}" class="{{ request()->routeIs('php') ? 'active' : '' }}">PHP</a></li>
            <li><a href="{{ route('html') }}" class="{{ request()->routeIs('html') ? 'active' : '' }}">HTML</a></li>
            <li><a href="{{ route('css') }}" class="{{ request()->routeIs('css') ? 'active' : '' }}">CSS</a></li>
            <li><a href="{{ route('js') }}" class="{{ request()->routeIs('js') ? 'active' : '' }}">JS</a></li>
        </ul>
        <div class="nav-actions">
            @guest
                <a href="{{ route('login') }}" class="auth-link">Log In</a>
                <a href="{{ route('register') }}" class="btn-primary" style="padding: 0.5rem 1.5rem; font-size: 0.9rem;">Sign Up</a>
            @else
                <a href="{{ route('dashboard') }}" class="auth-link">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="auth-link" style="background:none; border:none; cursor:pointer; font-family:inherit; font-size:1rem;">Logout</button>
                </form>
            @endguest
            <button id="theme-toggle" class="theme-toggle" aria-label="Toggle Theme">
                <i class="fa-solid fa-moon"></i>
            </button>
        </div>
    </nav>

    <style>
        .auth-link {
            color: var(--text-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition-smooth);
        }
        .auth-link:hover {
            color: var(--accent-primary);
        }
    </style>

    <!-- App Container (Sidebar + Main Content) -->
    <div class="app-container">
        @hasSection('sidebar')
            <aside class="sidebar glass-panel" style="border-radius: 0; border-top: none; border-bottom: none; border-left: none;">
                @yield('sidebar')
            </aside>
            <main class="main-content">
                @yield('content')
            </main>
        @else
            <main class="main-content" style="max-width: 100%; width: 100%; display: flex; justify-content: center; align-items: center; padding: 2rem 0; min-height: calc(100vh - 73px);">
                @yield('content')
            </main>
        @endif
    </div>

    <!-- Theme Toggle Script -->
    <script>
        const toggle = document.getElementById('theme-toggle');
        const icon = toggle.querySelector('i');
        const body = document.body;

        // Check local storage for theme
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme) {
            body.setAttribute('data-theme', savedTheme);
            updateIcon(savedTheme);
        }

        toggle.addEventListener('click', () => {
            const currentTheme = body.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            body.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateIcon(newTheme);
        });

        function updateIcon(theme) {
            if (theme === 'dark') {
                icon.className = 'fa-solid fa-moon';
            } else {
                icon.className = 'fa-solid fa-sun';
            }
        }
    </script>
</body>
</html>

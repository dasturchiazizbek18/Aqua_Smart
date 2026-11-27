<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#a4e1f2">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Aqua Smart — Admin kirish</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cpath fill='%230b84c4' d='M32 6C21 21 12 31 12 42a20 20 0 0 0 40 0c0-11-9-21-20-36z'/%3E%3C/svg%3E">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="aqua-body">
    <main class="auth-shell">
        <div class="auth-card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-block-end:1.5rem;">
                <a class="site-logo" href="{{ route('home') }}" aria-label="Aqua Smart bosh sahifa">
                    <svg width="24" height="24" viewBox="0 0 36 36" fill="none" aria-hidden="true">
                        <path d="M18 3C11.5 12 6.5 17.8 6.5 23.6C6.5 29.9 11.65 34.5 18 34.5C24.35 34.5 29.5 29.9 29.5 23.6C29.5 17.8 24.5 12 18 3Z" fill="#0B84C4"/>
                        <path d="M13.6 16.2C11.9 19.3 11.4 22.3 12.4 25.4" stroke="#E0F7FF" stroke-width="2.4" stroke-linecap="round"/>
                    </svg>
                    <span>Aqua Smart</span>
                </a>

                <a href="{{ route('home') }}" class="btn-nav-ghost" style="padding:0.38rem 0.8rem;font-size:0.78rem;">
                    ← Bosh sahifa
                </a>
            </div>

            {{ $slot }}
        </div>
    </main>
</body>
</html>

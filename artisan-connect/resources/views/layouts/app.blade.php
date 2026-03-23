<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'MiabeSiteAB') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-shell">
                <a href="/" class="brand-block">
                    <span class="brand-mark">
                        <img src="{{ asset('images/image0.jpeg') }}" alt="MiabeSiteAB" class="brand-mark-image">
                    </span>
                    <span class="brand-copy">
                        <span class="brand">{{ config('app.name', 'MiabeSiteAB') }}</span>
                        <span class="brand-subtitle">R&eacute;seau local pour artisans, vendeurs et clients</span>
                    </span>
                </a>

                <nav class="nav" aria-label="Navigation principale">
                    <a class="nav-link" href="{{ route('search.index') }}">
                        <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="m21 21-4.3-4.3M18 10.5a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z"></path>
                        </svg>
                        Recherche
                    </a>
                    <a class="nav-link" href="/artisans">
                        <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M12 14a7 7 0 1 0 0-14 7 7 0 0 0 0 14Zm0 0c-5.33 0-9.72 3.2-11 7.5M12 14c5.33 0 9.72 3.2 11 7.5"></path>
                        </svg>
                        Artisans
                    </a>
                    <a class="nav-link" href="/vendors">
                        <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M3 21h18M5 21V7l7-4 7 4v14M9 11h.01M15 11h.01M9 15h.01M15 15h.01"></path>
                        </svg>
                        Vendeurs
                    </a>
                    <a class="nav-link" href="/products">
                        <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="m3 7 9-4 9 4-9 4-9-4Zm0 0v10l9 4 9-4V7"></path>
                        </svg>
                        Produits
                    </a>
                    <a class="nav-link" href="/posts">
                        <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M7 10h10M7 14h6M5 21h14a2 2 0 0 0 2-2V7l-4-4H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2Z"></path>
                        </svg>
                        R&eacute;seau social
                    </a>
                    @auth
                        <a class="nav-link" href="{{ route('favorites.index') }}">
                            <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="m12 21-1.45-1.32C5.4 15.03 2 11.93 2 8.12 2 5.02 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09A6 6 0 0 1 16.5 3C19.58 3 22 5.02 22 8.12c0 3.8-3.4 6.91-8.55 11.56L12 21Z"></path>
                            </svg>
                            Favoris
                        </a>
                        <a class="nav-link" href="{{ route('notifications.index') }}">
                            <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M15 17h5l-1.4-1.4a2 2 0 0 1-.6-1.42V11a6 6 0 1 0-12 0v3.18c0 .53-.21 1.04-.59 1.42L4 17h5m6 0a3 3 0 1 1-6 0"></path>
                            </svg>
                            Notifications
                            @if (auth()->user()->unreadNotifications()->count())
                                <span class="pill">{{ auth()->user()->unreadNotifications()->count() }}</span>
                            @endif
                        </a>
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.9a2 2 0 0 0 2-1.6L21 7H7"></path>
                                <path d="M10 20a1 1 0 1 0 0 .01M18 20a1 1 0 1 0 0 .01"></path>
                            </svg>
                            Panier
                        </a>
                        <a class="nav-link" href="{{ route('messages.index') }}">
                            <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v10Z"></path>
                            </svg>
                            Messages
                        </a>
                        <a class="nav-link" href="{{ route('account') }}">
                            <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm-8 9a8 8 0 1 1 16 0"></path>
                            </svg>
                            Compte
                        </a>
                        @if ((auth()->user()->role?->value ?? auth()->user()->role) === 'admin')
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 13h8V3H3v10Zm10 8h8v-6h-8v6Zm0-18v8h8V3h-8ZM3 21h8v-6H3v6Z"></path>
                                </svg>
                                Admin
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="nav-link btn-link" type="submit">
                                <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M10 17l5-5-5-5M15 12H3M21 19V5"></path>
                                </svg>
                                D&eacute;connexion
                            </button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">
                            <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M10 17l5-5-5-5M15 12H3M21 19V5"></path>
                            </svg>
                            Connexion
                        </a>
                        <a class="nav-link nav-cta" href="{{ route('register') }}">
                            <svg class="icon icon-nav" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14"></path>
                            </svg>
                            Inscription
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <main class="container main">
        @if (session('status'))
            <div class="toast">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <div class="muted">MiabeSiteAB rassemble les talents locaux, les boutiques et les clients dans une interface plus claire et plus fiable.</div>
            <div class="muted">MVP</div>
        </div>
    </footer>
</body>
</html>

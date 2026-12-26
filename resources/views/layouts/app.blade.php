@php
    $logoUrl = file_exists(public_path('images/logo-sahaja.png'))
        ? asset('images/logo-sahaja.png')
        : 'https://i.ibb.co.com/bjsSTrVm/logo-SAHAJA-orange.png';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SAHAJA Store — Katalog Aplikasi Android & Windows')</title>
    <meta name="description" content="@yield('description', 'Kumpulan aplikasi Mod dan Open Source untuk Android & Windows pilihan dalam satu tempat.')">
    <link rel="icon" href="{{ $logoUrl }}">
    <link rel="apple-touch-icon" href="{{ $logoUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('sahaja-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                var theme = saved || (prefersDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', theme);
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col min-h-screen">
    {{-- Sticky Glassmorphism Header --}}
    <header x-data="{ mobileOpen: false }" class="sahaja-header">
        <div class="sahaja-container h-full flex items-center justify-between gap-4">
            {{-- Brand --}}
            <a href="{{ route('store.index') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ $logoUrl }}" alt="SAHAJA Store" class="w-8 h-8 rounded-lg object-contain">
                <span class="font-bold text-[17px] tracking-tight text-[var(--text)]">
                    SAHAJA <span class="text-[var(--accent)]">Store</span>
                </span>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                <a href="{{ route('store.index') }}"
                   class="px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('store.index') ? 'text-[var(--accent)] bg-[var(--accent-soft)]' : 'text-[var(--text-2)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]' }}">
                    Katalog
                </a>
                <a href="{{ route('store.index') }}#tentang"
                   class="px-3 py-2 rounded-lg text-[var(--text-2)] hover:text-[var(--text)] hover:bg-[var(--surface-2)] transition-colors">
                    Tentang
                </a>
                @auth
                    <a href="{{ route('user.dashboard') }}"
                       class="px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('user.dashboard') ? 'text-[var(--accent)] bg-[var(--accent-soft)]' : 'text-[var(--text-2)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]' }}">
                        Aplikasi Saya
                    </a>
                    <a href="{{ route('user.apps.create') }}"
                       class="px-3 py-2 rounded-lg transition-colors {{ request()->routeIs('user.apps.create') ? 'text-[var(--accent)] bg-[var(--accent-soft)]' : 'text-[var(--text-2)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]' }}">
                        Unggah App
                    </a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-3 py-2 rounded-lg text-[var(--accent)] hover:bg-[var(--accent-soft)] font-semibold transition-colors">
                            Admin
                        </a>
                    @endif
                @endauth
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2">
                {{-- App Launcher (9-dot SAHAJA Suite) --}}
                @include('partials.app-launcher')

                {{-- Theme Toggle --}}
                <button
                    type="button"
                    x-data
                    @click="$store.theme.toggle()"
                    aria-label="Ganti tema"
                    class="w-9 h-9 rounded-full flex items-center justify-center border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] text-[var(--text-2)] transition-colors cursor-pointer"
                >
                    <svg x-show="!$store.theme.dark" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <svg x-show="$store.theme.dark" x-cloak class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </button>

                @auth
                    <div class="hidden md:flex items-center gap-2">
                        <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] transition-colors">
                            @if (auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="w-6 h-6 rounded-full object-cover">
                            @else
                                <span class="w-6 h-6 rounded-full bg-[var(--accent)] text-white text-xs font-bold flex items-center justify-center">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                            @endif
                            <span class="text-xs font-semibold text-[var(--text)] max-w-[110px] truncate">{{ auth()->user()->username ?: auth()->user()->name }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-full text-xs font-semibold text-[var(--muted)] hover:text-red-500 hover:bg-red-500/10 transition-colors cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('auth.sahaja.redirect') }}"
                       class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-semibold bg-[var(--accent)] hover:bg-[var(--accent-hover)] text-white transition-colors">
                        Masuk SAHAJA ID
                    </a>
                @endauth

                {{-- Mobile Hamburger --}}
                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    aria-label="Menu navigasi"
                    class="md:hidden w-9 h-9 rounded-full flex flex-col items-center justify-center gap-1.5 border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] cursor-pointer"
                >
                    <span class="w-4 h-0.5 bg-current rounded-full transition-transform duration-200" :class="mobileOpen ? 'translate-y-1 rotate-45' : ''"></span>
                    <span class="w-4 h-0.5 bg-current rounded-full transition-transform duration-200" :class="mobileOpen ? '-translate-y-1 -rotate-45' : ''"></span>
                </button>
            </div>
        </div>

        {{-- Mobile Nav (smooth 0fr -> 1fr expand) --}}
        <div class="md:hidden mobile-nav-wrap" :class="mobileOpen ? 'open' : ''">
            <div class="mobile-nav-inner">
                <div class="sahaja-container py-4 flex flex-col gap-1 text-sm font-medium">
                    <a href="{{ route('store.index') }}" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg hover:bg-[var(--surface-2)] text-[var(--text)]">Katalog</a>
                    <a href="{{ route('store.index') }}#tentang" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg hover:bg-[var(--surface-2)] text-[var(--text-2)]">Tentang</a>
                    @auth
                        <a href="{{ route('user.dashboard') }}" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg hover:bg-[var(--surface-2)] text-[var(--text)]">Aplikasi Saya</a>
                        <a href="{{ route('user.apps.create') }}" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg hover:bg-[var(--surface-2)] text-[var(--text)]">Unggah Aplikasi</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" @click="mobileOpen = false" class="px-3 py-2.5 rounded-lg bg-[var(--accent-soft)] text-[var(--accent)] font-semibold">Admin Panel</a>
                        @endif
                        <div class="pt-2 mt-2 border-t border-[var(--border)] flex items-center justify-between px-3">
                            <span class="text-xs text-[var(--muted)]">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-xs font-semibold text-red-500">Keluar</button>
                            </form>
                        </div>
                    @else
                        <div class="pt-2 mt-2 border-t border-[var(--border)]">
                            <a href="{{ route('auth.sahaja.redirect') }}" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-full text-sm font-semibold bg-[var(--accent)] text-white">
                                Masuk dengan SAHAJA ID
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if (session('success') || session('error'))
        <div class="sahaja-container pt-4">
            @if (session('success'))
                <div class="flex items-center gap-3 px-4 py-3 rounded-[var(--radius)] border border-emerald-500/25 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 text-sm font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center gap-3 px-4 py-3 rounded-[var(--radius)] border border-red-500/25 bg-red-500/10 text-red-700 dark:text-red-300 text-sm font-medium">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer (3-col grid: brand 1.4fr + nav 1fr + legal 1fr) --}}
    <footer class="mt-20 border-t border-[var(--border)] bg-[var(--bg-2)]">
        <div class="sahaja-container py-12">
            <div class="grid grid-cols-1 md:grid-cols-[1.4fr_1fr_1fr] gap-8 pb-8 border-b border-[var(--border)]">
                <div>
                    <a href="{{ route('store.index') }}" class="inline-flex items-center gap-2.5 mb-3">
                        <img src="{{ $logoUrl }}" alt="SAHAJA Store" class="w-8 h-8 rounded-lg object-contain">
                        <span class="font-bold text-[17px] text-[var(--text)]">SAHAJA <span class="text-[var(--accent)]">Store</span></span>
                    </a>
                    <p class="text-sm text-[var(--muted)] max-w-sm leading-relaxed">
                        Kumpulan aplikasi Mod dan Open Source untuk Android &amp; Windows pilihan dalam satu tempat, dikurasi dan dimoderasi oleh komunitas SAHAJA.
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--muted)] mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('store.index') }}" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">Katalog Aplikasi</a></li>
                        <li><a href="{{ route('store.index', ['category' => 'apk']) }}" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">Android (APK)</a></li>
                        <li><a href="{{ route('store.index', ['category' => 'exe']) }}" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">Windows (EXE)</a></li>
                        @auth
                            <li><a href="{{ route('user.apps.create') }}" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">Unggah Aplikasi</a></li>
                        @else
                            <li><a href="{{ route('auth.sahaja.redirect') }}" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">Masuk SAHAJA ID</a></li>
                        @endauth
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--muted)] mb-3">Ekosistem SAHAJA</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="https://auth.sahaja-ai.my.id" target="_blank" rel="noopener noreferrer" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">SAHAJA ID</a></li>
                        <li><a href="https://cloud.sahaja-ai.my.id" target="_blank" rel="noopener noreferrer" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">Cloud SAHAJA</a></li>
                        <li><a href="https://tempmail.sahaja-ai.my.id" target="_blank" rel="noopener noreferrer" class="text-[var(--text-2)] hover:text-[var(--accent)] transition-colors">SAHAJA TempMail</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 space-y-2 text-xs text-[var(--muted)] leading-relaxed">
                <p>
                    SAHAJA Store bukan toko aplikasi resmi dan tidak berafiliasi dengan Google Play, Microsoft Store, maupun pengembang pihak ketiga mana pun. Semua tautan unduhan dikontribusikan oleh pengguna dan diarahkan langsung ke sumber eksternal atau Cloud SAHAJA. Pengguna bertanggung jawab penuh atas penggunaan aplikasi yang diunduh.
                </p>
                <p class="text-[var(--muted-2)]">
                    &copy; {{ date('Y') }} SAHAJA Store. Semua hak cipta merek dagang dimiliki oleh masing-masing pemiliknya.
                </p>
            </div>
        </div>
    </footer>

    {{-- Global Alpine Confirm Modal --}}
    <div
        x-data
        x-show="$store.confirm.open"
        x-on:keydown.escape.window="$store.confirm.cancel()"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center p-4"
    >
        <div
            class="absolute inset-0 bg-black/60 backdrop-blur-[8px]"
            @click="$store.confirm.cancel()"
        ></div>
        <div class="relative modal-box w-full max-w-md p-6 z-10">
            <h3 class="text-lg font-bold text-[var(--text)] mb-2" x-text="$store.confirm.title"></h3>
            <p class="text-sm text-[var(--muted)] mb-6 leading-relaxed" x-text="$store.confirm.message"></p>
            <div class="flex justify-end gap-2">
                <button
                    type="button"
                    @click="$store.confirm.cancel()"
                    class="px-4 py-2 rounded-[var(--radius-sm)] text-sm font-semibold border border-[var(--border)] bg-[var(--surface-2)] hover:bg-[var(--surface-3)] text-[var(--text)] transition-colors cursor-pointer"
                    x-text="$store.confirm.cancelText"
                ></button>
                <button
                    type="button"
                    @click="$store.confirm.confirm()"
                    class="px-4 py-2 rounded-[var(--radius-sm)] text-sm font-semibold text-white transition-colors cursor-pointer"
                    :class="$store.confirm.variant === 'danger' ? 'bg-red-600 hover:bg-red-700' : 'bg-[var(--accent)] hover:bg-[var(--accent-hover)]'"
                    x-text="$store.confirm.confirmText"
                ></button>
            </div>
        </div>
    </div>
</body>
</html>


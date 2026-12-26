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
    <title>@yield('title', 'Admin Panel — SAHAJA Store')</title>
    <link rel="icon" href="{{ $logoUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('sahaja-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.setAttribute('data-theme', saved || (prefersDark ? 'dark' : 'light'));
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--bg-2)] text-[var(--text)]" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black/50 backdrop-blur-xs z-40 lg:hidden"
        ></div>

        {{-- Sidebar --}}
        <aside
            class="fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-[var(--surface)] border-r border-[var(--border)] flex flex-col transition-transform duration-200 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-[var(--border)]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ $logoUrl }}" alt="SAHAJA" class="w-7 h-7 rounded-lg object-contain">
                    <div>
                        <div class="font-bold text-sm leading-tight">SAHAJA Store</div>
                        <div class="text-[11px] text-[var(--accent)] font-semibold">Admin Moderasi</div>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1 text-[var(--muted)]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 p-3 space-y-1 text-sm font-medium overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-[var(--radius-sm)] transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[var(--accent-soft)] text-[var(--accent)] font-semibold' : 'text-[var(--text-2)] hover:bg-[var(--surface-2)]' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('admin.apps.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-[var(--radius-sm)] transition-colors {{ request()->routeIs('admin.apps.*') ? 'bg-[var(--accent-soft)] text-[var(--accent)] font-semibold' : 'text-[var(--text-2)] hover:bg-[var(--surface-2)]' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Moderasi Aplikasi
                </a>
                <a href="{{ route('admin.logs.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-[var(--radius-sm)] transition-colors {{ request()->routeIs('admin.logs.*') ? 'bg-[var(--accent-soft)] text-[var(--accent)] font-semibold' : 'text-[var(--text-2)] hover:bg-[var(--surface-2)]' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Log Moderasi
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-[var(--radius-sm)] transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[var(--accent-soft)] text-[var(--accent)] font-semibold' : 'text-[var(--text-2)] hover:bg-[var(--surface-2)]' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    Pengguna
                </a>
            </nav>

            <div class="p-3 border-t border-[var(--border)] space-y-1">
                <a href="{{ route('store.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-[var(--radius-sm)] text-xs font-semibold text-[var(--text-2)] hover:bg-[var(--surface-2)]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Katalog
                </a>
            </div>
        </aside>

        {{-- Main Column --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 h-16 px-4 sm:px-6 bg-[var(--header-bg)] backdrop-blur-md border-b border-[var(--border)] flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--text)]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-base font-bold text-[var(--text)]">@yield('heading', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2.5">
                    @include('partials.app-launcher')

                    <button
                        type="button"
                        x-data
                        @click="$store.theme.toggle()"
                        aria-label="Ganti tema"
                        class="w-9 h-9 rounded-full flex items-center justify-center border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] text-[var(--text-2)] cursor-pointer"
                    >
                        <svg x-show="!$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="$store.theme.dark" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>

                    <span class="hidden sm:inline text-xs font-medium text-[var(--muted)]">{{ auth()->user()->name }}</span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-7xl w-full mx-auto space-y-6">
                @if (session('success'))
                    <div class="flex items-center gap-3 px-4 py-3 rounded-[var(--radius)] border border-emerald-500/25 bg-emerald-500/10 text-emerald-700 dark:text-emerald-300 text-sm font-medium">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="flex items-center gap-3 px-4 py-3 rounded-[var(--radius)] border border-red-500/25 bg-red-500/10 text-red-700 dark:text-red-300 text-sm font-medium">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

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


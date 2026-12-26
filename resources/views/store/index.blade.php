@extends('layouts.app')

@section('title', 'SAHAJA Store — Unduh Aplikasi Android & Windows')

@section('content')
    {{-- Hero Section --}}
    <section class="pt-12 pb-10 sm:pt-16 sm:pb-12">
        <div class="sahaja-container text-center max-w-3xl mx-auto">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[var(--accent-soft)] text-[var(--accent)] text-xs font-semibold mb-5">
                <span class="w-2 h-2 rounded-full bg-[var(--accent)]"></span>
                Katalog Aplikasi Komunitas SAHAJA
            </div>

            <h1 class="hero-title text-[var(--text)] mb-4">
                Unduh aplikasi favoritmu di <em>SAHAJA Store</em>
            </h1>

            <p class="text-[var(--muted)] text-base sm:text-lg max-w-2xl mx-auto mb-8 leading-relaxed">
                Kumpulan aplikasi Mod dan Open Source untuk Android &amp; Windows pilihan dalam satu tempat
            </p>

            {{-- Pill Search Bar --}}
            <form action="{{ route('store.index') }}" method="GET" class="max-w-xl mx-auto">
                @if ($cat)
                    <input type="hidden" name="category" value="{{ $cat }}">
                @endif
                @if ($sort && $sort !== 'recent')
                    <input type="hidden" name="sort" value="{{ $sort }}">
                @endif

                <div class="relative flex items-center">
                    <span class="absolute left-4 text-[var(--muted)] pointer-events-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>

                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari aplikasi, tools, atau kategori..."
                        class="w-full pl-12 pr-24 py-3.5 rounded-full bg-[var(--surface)] border border-[var(--border)] focus:border-[var(--accent)] focus:ring-4 focus:ring-[var(--accent-soft)] text-sm text-[var(--text)] placeholder:text-[var(--muted-2)] outline-none shadow-sm transition-all"
                    >

                    @if ($q)
                        <a href="{{ route('store.index', array_filter(['category' => $cat, 'sort' => $sort !== 'recent' ? $sort : null])) }}"
                           aria-label="Hapus pencarian"
                           class="absolute right-14 p-1.5 rounded-full text-[var(--muted)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif

                    <button type="submit" class="absolute right-2 px-4 py-2 rounded-full bg-[var(--accent)] hover:bg-[var(--accent-hover)] text-white text-xs font-semibold transition-colors cursor-pointer">
                        Cari
                    </button>
                </div>
            </form>
        </div>
    </section>

    {{-- Filter Chips + Controls + Catalog --}}
    <section class="pb-12" x-data="{ viewMode: localStorage.getItem('sahaja-view') || 'grid', setView(m) { this.viewMode = m; try { localStorage.setItem('sahaja-view', m); } catch (e) {} } }">
        <div class="sahaja-container">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                {{-- Category Chips --}}
                <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                    @php
                        $chips = [
                            ['key' => null,    'label' => 'Semua',   'count' => $counts['all']],
                            ['key' => 'apk',   'label' => 'Android', 'count' => $counts['apk']],
                            ['key' => 'exe',   'label' => 'Windows', 'count' => $counts['exe']],
                            ['key' => 'zip',   'label' => 'Arsip',   'count' => $counts['zip']],
                            ['key' => 'other', 'label' => 'Lainnya', 'count' => $counts['other']],
                        ];
                    @endphp
                    @foreach ($chips as $chip)
                        @php
                            $isActive = ($cat === $chip['key']) || (! $cat && $chip['key'] === null);
                            $params = array_filter([
                                'q'        => $q ?: null,
                                'category' => $chip['key'],
                                'sort'     => $sort !== 'recent' ? $sort : null,
                            ]);
                        @endphp
                        <a href="{{ route('store.index', $params) }}" class="chip {{ $isActive ? 'active' : '' }}">
                            <span>{{ $chip['label'] }}</span>
                            <span class="text-[11px] opacity-75">{{ $chip['count'] }}</span>
                        </a>
                    @endforeach
                </div>

                {{-- Sort & Grid/List Toggle --}}
                <div class="flex items-center gap-2 shrink-0">
                    <div class="inline-flex rounded-full border border-[var(--border)] bg-[var(--surface)] p-0.5 text-xs font-medium">
                        <a href="{{ route('store.index', array_filter(['q' => $q ?: null, 'category' => $cat, 'sort' => 'recent'])) }}"
                           class="px-3 py-1.5 rounded-full transition-colors {{ $sort !== 'popular' ? 'bg-[var(--surface-2)] text-[var(--text)] font-semibold' : 'text-[var(--muted)] hover:text-[var(--text)]' }}">
                            Terbaru
                        </a>
                        <a href="{{ route('store.index', array_filter(['q' => $q ?: null, 'category' => $cat, 'sort' => 'popular'])) }}"
                           class="px-3 py-1.5 rounded-full transition-colors {{ $sort === 'popular' ? 'bg-[var(--surface-2)] text-[var(--text)] font-semibold' : 'text-[var(--muted)] hover:text-[var(--text)]' }}">
                            Populer
                        </a>
                    </div>

                    <div class="inline-flex rounded-full border border-[var(--border)] bg-[var(--surface)] p-0.5">
                        <button type="button" @click="setView('grid')" aria-label="Tampilan Grid"
                                class="p-1.5 rounded-full cursor-pointer transition-colors"
                                :class="viewMode === 'grid' ? 'bg-[var(--surface-2)] text-[var(--accent)]' : 'text-[var(--muted)]'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        </button>
                        <button type="button" @click="setView('list')" aria-label="Tampilan List"
                                class="p-1.5 rounded-full cursor-pointer transition-colors"
                                :class="viewMode === 'list' ? 'bg-[var(--surface-2)] text-[var(--accent)]' : 'text-[var(--muted)]'">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            @if ($apps->isEmpty())
                {{-- Empty State --}}
                <div class="surface-card py-16 px-6 text-center">
                    <div class="w-14 h-14 mx-auto mb-4 rounded-full bg-[var(--accent-soft)] text-[var(--accent)] flex items-center justify-center">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[var(--text)] mb-1">
                        {{ $q ? 'Aplikasi tidak ditemukan' : 'Belum ada aplikasi di katalog' }}
                    </h3>
                    <p class="text-sm text-[var(--muted)] max-w-md mx-auto mb-6">
                        {{ $q ? "Tidak ada hasil untuk \"{$q}\". Coba kata kunci atau kategori lain." : 'Jadilah yang pertama berkontribusi dengan mengunggah tautan aplikasi pilihanmu.' }}
                    </p>
                    @if ($q || $cat)
                        <a href="{{ route('store.index') }}" class="inline-flex items-center px-4 py-2 rounded-full bg-[var(--surface-2)] text-sm font-semibold text-[var(--text)] hover:bg-[var(--surface-3)]">
                            Reset Filter
                        </a>
                    @else
                        <a href="{{ auth()->check() ? route('user.apps.create') : route('auth.sahaja.redirect') }}"
                           class="inline-flex items-center px-5 py-2.5 rounded-full bg-[var(--accent)] hover:bg-[var(--accent-hover)] text-white text-sm font-semibold">
                            Unggah Aplikasi
                        </a>
                    @endif
                </div>
            @else
                {{-- Grid View --}}
                <div x-show="viewMode === 'grid'" class="apps-grid">
                    @foreach ($apps as $app)
                        @php [$c1, $c2] = $app->icon_gradient; @endphp
                        <div class="app-card flex flex-col justify-between gap-4">
                            <a href="{{ route('store.show', $app->slug) }}" class="block group">
                                <div class="flex items-start justify-between gap-3 mb-3.5">
                                    <div class="app-icon-box" style="background: linear-gradient(135deg, {{ $c1 }}, {{ $c2 }});">
                                        @if ($app->icon_url)
                                            <img src="{{ $app->icon_url }}" alt="{{ $app->name }}" loading="lazy">
                                        @else
                                            <span>{{ strtoupper(substr($app->name, 0, 1)) }}</span>
                                        @endif
                                        <span class="platform-badge">{{ $app->category_short }}</span>
                                    </div>
                                    @if ($app->size_mb_display)
                                        <span class="text-[11px] font-medium text-[var(--muted)] bg-[var(--surface-2)] px-2 py-0.5 rounded-md">
                                            {{ $app->size_mb_display }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="font-semibold text-[15px] text-[var(--text)] group-hover:text-[var(--accent)] transition-colors line-clamp-2 leading-snug mb-1">
                                    {{ $app->name }}
                                </h3>
                                <p class="text-xs text-[var(--muted)] line-clamp-1">
                                    {{ $app->version ? 'v' . ltrim($app->version, 'vV') . ' · ' : '' }}{{ $app->user?->username ? '@' . $app->user->username : ($app->user?->name ?? 'Komunitas') }}
                                </p>
                            </a>

                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-[var(--border)]">
                                <span class="inline-flex items-center gap-1 text-xs text-[var(--muted)]">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    {{ number_format($app->download_count) }}
                                </span>
                                <a href="{{ route('store.download', $app->slug) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn-download-soft px-3.5 py-1.5 inline-flex items-center gap-1.5">
                                    Unduh
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- List View --}}
                <div x-show="viewMode === 'list'" x-cloak class="space-y-3">
                    @foreach ($apps as $app)
                        @php [$c1, $c2] = $app->icon_gradient; @endphp
                        <div class="app-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <a href="{{ route('store.show', $app->slug) }}" class="flex items-center gap-4 min-w-0 group">
                                <div class="app-icon-box" style="background: linear-gradient(135deg, {{ $c1 }}, {{ $c2 }});">
                                    @if ($app->icon_url)
                                        <img src="{{ $app->icon_url }}" alt="{{ $app->name }}" loading="lazy">
                                    @else
                                        <span>{{ strtoupper(substr($app->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="platform-badge">{{ $app->category_short }}</span>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-semibold text-base text-[var(--text)] group-hover:text-[var(--accent)] transition-colors truncate">
                                        {{ $app->name }}
                                    </h3>
                                    <p class="text-xs text-[var(--muted)] line-clamp-1 mt-0.5">{{ $app->description }}</p>
                                    <div class="flex flex-wrap items-center gap-2 mt-1.5 text-xs text-[var(--muted)]">
                                        @if ($app->version)
                                            <span>v{{ ltrim($app->version, 'vV') }}</span>
                                        @endif
                                        @if ($app->size_mb_display)
                                            <span>· {{ $app->size_mb_display }}</span>
                                        @endif
                                        <span>· {{ number_format($app->download_count) }} unduhan</span>
                                        <span>· {{ $app->user?->username ? '@' . $app->user->username : ($app->user?->name ?? 'Komunitas') }}</span>
                                    </div>
                                </div>
                            </a>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('store.show', $app->slug) }}" class="px-3.5 py-2 rounded-full text-xs font-semibold border border-[var(--border)] text-[var(--text-2)] hover:bg-[var(--surface-2)]">
                                    Detail
                                </a>
                                <a href="{{ route('store.download', $app->slug) }}" target="_blank" rel="noopener noreferrer" class="btn-download-soft px-4 py-2">
                                    Unduh
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if ($apps->hasPages())
                    <div class="mt-8">
                        {{ $apps->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    {{-- About Section (3 feature cards) --}}
    <section id="tentang" class="py-12 border-t border-[var(--border)]">
        <div class="sahaja-container">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <h2 class="section-title text-[var(--text)] mb-2">Kenapa SAHAJA Store?</h2>
                <p class="text-sm text-[var(--muted)]">
                    Dibuat ringan, transparan, dan terintegrasi langsung dengan ekosistem SAHAJA ID.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <x-card>
                    <div class="w-11 h-11 rounded-[var(--radius-sm)] bg-[var(--accent-soft)] text-[var(--accent)] flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-bold text-base text-[var(--text)] mb-1.5">Dimoderasi Admin</h3>
                    <p class="text-sm text-[var(--muted)] leading-relaxed">
                        Setiap kiriman aplikasi melewati tinjauan admin sebelum tampil di katalog publik agar tautan tetap aman dan relevan.
                    </p>
                </x-card>

                <x-card>
                    <div class="w-11 h-11 rounded-[var(--radius-sm)] bg-[var(--accent-soft)] text-[var(--accent)] flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="font-bold text-base text-[var(--text)] mb-1.5">Langsung ke Sumber</h3>
                    <p class="text-sm text-[var(--muted)] leading-relaxed">
                        Tanpa iklan popup atau shortlink berlapis. Unduh langsung dari Cloud SAHAJA atau tautan rilis resmi pengembang.
                    </p>
                </x-card>

                <x-card>
                    <div class="w-11 h-11 rounded-[var(--radius-sm)] bg-[var(--accent-soft)] text-[var(--accent)] flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-base text-[var(--text)] mb-1.5">Kontribusi Komunitas</h3>
                    <p class="text-sm text-[var(--muted)] leading-relaxed">
                        Masuk dengan SAHAJA ID untuk ikut berbagi tautan aplikasi Mod atau Open Source favoritmu ke seluruh pengguna.
                    </p>
                </x-card>
            </div>
        </div>
    </section>
@endsection


@extends('layouts.app')

@section('title', $app->name . ' — SAHAJA Store')
@section('description', \Illuminate\Support\Str::limit($app->description, 155))

@section('content')
    @php [$c1, $c2] = $app->icon_gradient; @endphp
    <div class="sahaja-container py-8 sm:py-10">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-[var(--muted)] mb-6">
            <a href="{{ route('store.index') }}" class="hover:text-[var(--accent)]">Katalog</a>
            <span>/</span>
            <a href="{{ route('store.index', ['category' => $app->category]) }}" class="hover:text-[var(--accent)]">{{ $app->category_label }}</a>
            <span>/</span>
            <span class="text-[var(--text)] truncate">{{ $app->name }}</span>
        </nav>

        {{-- App Header Card --}}
        <x-card padding="p-6 sm:p-8" class="mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-start gap-5">
                    <div class="w-20 h-20 rounded-[20px] shrink-0 relative flex items-center justify-center text-white text-3xl font-bold shadow-sm"
                         style="background: linear-gradient(135deg, {{ $c1 }}, {{ $c2 }});">
                        @if ($app->icon_url)
                            <img src="{{ $app->icon_url }}" alt="{{ $app->name }}" class="w-full h-full object-cover rounded-[20px]">
                        @else
                            <span>{{ strtoupper(substr($app->name, 0, 1)) }}</span>
                        @endif
                        <span class="platform-badge">{{ $app->category_short }}</span>
                    </div>

                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            <x-badge variant="accent">{{ $app->category_label }}</x-badge>
                            @if ($app->download_source === 'cloud_sahaja')
                                <x-badge variant="success">Cloud SAHAJA</x-badge>
                            @endif
                            @if ($app->license_info)
                                <x-badge>{{ $app->license_info }}</x-badge>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-bold text-[var(--text)] tracking-tight">{{ $app->name }}</h1>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-sm text-[var(--muted)]">
                            @if ($app->version)
                                <span>Versi <strong class="text-[var(--text-2)]">{{ $app->version }}</strong></span>
                            @endif
                            @if ($app->size_mb_display)
                                <span>Ukuran <strong class="text-[var(--text-2)]">{{ $app->size_mb_display }}</strong></span>
                            @endif
                            <span><strong class="text-[var(--text-2)]">{{ number_format($app->download_count) }}</strong> unduhan</span>
                            <span>Oleh <strong class="text-[var(--text-2)]">{{ $app->user?->username ? '@' . $app->user->username : ($app->user?->name ?? 'Komunitas') }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:items-end gap-2 shrink-0">
                    <a href="{{ route('store.download', $app->slug) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-[var(--accent)] hover:bg-[var(--accent-hover)] text-white font-semibold text-sm shadow-sm transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Unduh Aplikasi
                    </a>
                    <span class="text-[11px] text-[var(--muted)]">
                        Sumber: {{ $app->download_source === 'cloud_sahaja' ? 'Cloud SAHAJA' : 'Tautan Eksternal' }}
                    </span>
                </div>
            </div>
        </x-card>

        {{-- Screenshots Carousel --}}
        @if (! empty($app->screenshots))
            <x-card padding="p-6" class="mb-6">
                <h2 class="text-base font-bold text-[var(--text)] mb-4">Tangkapan Layar</h2>
                <div class="flex gap-4 overflow-x-auto pb-2 snap-x">
                    @foreach ($app->screenshots as $shot)
                        <a href="{{ $shot }}" target="_blank" rel="noopener noreferrer" class="shrink-0 snap-start">
                            <img src="{{ $shot }}" alt="Screenshot {{ $app->name }}" loading="lazy"
                                 class="h-56 sm:h-64 w-auto rounded-[var(--radius)] border border-[var(--border)] object-cover hover:opacity-95 transition-opacity">
                        </a>
                    @endforeach
                </div>
            </x-card>
        @endif

        {{-- Description & Info --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <x-card padding="p-6" class="lg:col-span-2">
                <h2 class="text-base font-bold text-[var(--text)] mb-3">Deskripsi</h2>
                <div class="text-sm text-[var(--text-2)] leading-relaxed whitespace-pre-line">{{ $app->description }}</div>
            </x-card>

            <x-card padding="p-6" class="h-fit">
                <h2 class="text-base font-bold text-[var(--text)] mb-4">Informasi</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-2 pb-2.5 border-b border-[var(--border)]">
                        <dt class="text-[var(--muted)]">Kategori</dt>
                        <dd class="font-medium text-[var(--text)]">{{ $app->category_label }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 pb-2.5 border-b border-[var(--border)]">
                        <dt class="text-[var(--muted)]">Versi</dt>
                        <dd class="font-medium text-[var(--text)]">{{ $app->version ?: '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 pb-2.5 border-b border-[var(--border)]">
                        <dt class="text-[var(--muted)]">Ukuran</dt>
                        <dd class="font-medium text-[var(--text)]">{{ $app->size_mb_display ?: '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 pb-2.5 border-b border-[var(--border)]">
                        <dt class="text-[var(--muted)]">Lisensi / Sumber</dt>
                        <dd class="font-medium text-[var(--text)]">{{ $app->license_info ?: '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-2">
                        <dt class="text-[var(--muted)]">Diperbarui</dt>
                        <dd class="font-medium text-[var(--text)]">{{ $app->updated_at->format('d M Y') }}</dd>
                    </div>
                </dl>
            </x-card>
        </div>

        {{-- Related Apps --}}
        @if ($related->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-lg font-bold text-[var(--text)] mb-4">Aplikasi Serupa</h2>
                <div class="apps-grid">
                    @foreach ($related as $item)
                        @php [$rc1, $rc2] = $item->icon_gradient; @endphp
                        <a href="{{ route('store.show', $item->slug) }}" class="app-card block group">
                            <div class="app-icon-box mb-3" style="background: linear-gradient(135deg, {{ $rc1 }}, {{ $rc2 }});">
                                @if ($item->icon_url)
                                    <img src="{{ $item->icon_url }}" alt="{{ $item->name }}" loading="lazy">
                                @else
                                    <span>{{ strtoupper(substr($item->name, 0, 1)) }}</span>
                                @endif
                                <span class="platform-badge">{{ $item->category_short }}</span>
                            </div>
                            <h3 class="font-semibold text-sm text-[var(--text)] group-hover:text-[var(--accent)] line-clamp-2">{{ $item->name }}</h3>
                            <p class="text-xs text-[var(--muted)] mt-1">{{ number_format($item->download_count) }} unduhan</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection


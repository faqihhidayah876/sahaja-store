@extends('layouts.app')

@section('title', 'Aplikasi Saya — SAHAJA Store')

@section('content')
    <div class="sahaja-container py-8 sm:py-10 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-[var(--text)]">Aplikasi Saya</h1>
                <p class="text-sm text-[var(--muted)] mt-0.5">Kelola aplikasi yang kamu kirimkan ke SAHAJA Store.</p>
            </div>
            <a href="{{ route('user.apps.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[var(--accent)] hover:bg-[var(--accent-hover)] text-white text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Unggah Aplikasi
            </a>
        </div>

        {{-- Summary Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <x-card padding="p-4">
                <div class="text-xs text-[var(--muted)]">Total Kiriman</div>
                <div class="text-2xl font-bold text-[var(--text)] mt-1">{{ $summary['total'] }}</div>
            </x-card>
            <x-card padding="p-4">
                <div class="text-xs text-[var(--muted)]">Disetujui</div>
                <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ $summary['approved'] }}</div>
            </x-card>
            <x-card padding="p-4">
                <div class="text-xs text-[var(--muted)]">Menunggu Moderasi</div>
                <div class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ $summary['pending'] }}</div>
            </x-card>
            <x-card padding="p-4">
                <div class="text-xs text-[var(--muted)]">Total Unduhan</div>
                <div class="text-2xl font-bold text-[var(--accent)] mt-1">{{ number_format($summary['downloads']) }}</div>
            </x-card>
        </div>

        {{-- List Apps --}}
        @if ($apps->isEmpty())
            <x-card padding="py-14 px-6" class="text-center">
                <p class="text-base font-semibold text-[var(--text)] mb-1">Belum ada aplikasi</p>
                <p class="text-sm text-[var(--muted)] mb-5">Mulai unggah tautan aplikasi Android atau Windows pertamamu.</p>
                <a href="{{ route('user.apps.create') }}" class="inline-flex items-center px-5 py-2.5 rounded-full bg-[var(--accent)] text-white text-sm font-semibold">
                    Unggah Sekarang
                </a>
            </x-card>
        @else
            <div class="space-y-3">
                @foreach ($apps as $app)
                    @php [$c1, $c2] = $app->icon_gradient; @endphp
                    <x-card padding="p-5">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start gap-4 min-w-0">
                                <div class="app-icon-box" style="background: linear-gradient(135deg, {{ $c1 }}, {{ $c2 }});">
                                    @if ($app->icon_url)
                                        <img src="{{ $app->icon_url }}" alt="{{ $app->name }}">
                                    @else
                                        <span>{{ strtoupper(substr($app->name, 0, 1)) }}</span>
                                    @endif
                                    <span class="platform-badge">{{ $app->category_short }}</span>
                                </div>

                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1">
                                        <h3 class="font-bold text-base text-[var(--text)] truncate">{{ $app->name }}</h3>
                                        @php
                                            $statusLabel = match ($app->status) {
                                                'approved'   => 'Disetujui',
                                                'pending'    => 'Menunggu',
                                                'rejected'   => 'Ditolak',
                                                'taken_down' => 'Diturunkan',
                                                default      => $app->status,
                                            };
                                        @endphp
                                        <x-badge :variant="$app->status">{{ $statusLabel }}</x-badge>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-[var(--muted)]">
                                        <span>Slug: <code class="text-[var(--text-2)]">{{ $app->slug }}</code></span>
                                        @if ($app->version)
                                            <span>v{{ ltrim($app->version, 'vV') }}</span>
                                        @endif
                                        @if ($app->size_mb_display)
                                            <span>{{ $app->size_mb_display }}</span>
                                        @endif
                                        <span>{{ number_format($app->download_count) }} unduhan</span>
                                    </div>

                                    @if ($app->rejection_reason && in_array($app->status, ['rejected', 'taken_down']))
                                        <div class="mt-3 p-3 rounded-[var(--radius-sm)] bg-red-500/10 border border-red-500/20 text-xs text-red-700 dark:text-red-300">
                                            <strong>Alasan Moderasi:</strong> {{ $app->rejection_reason }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @if ($app->status === 'approved')
                                    <a href="{{ route('store.show', $app->slug) }}" class="px-3.5 py-2 rounded-[var(--radius-sm)] text-xs font-semibold border border-[var(--border)] hover:bg-[var(--surface-2)] text-[var(--text)]">
                                        Lihat
                                    </a>
                                @endif
                                <a href="{{ route('user.apps.edit', $app->id) }}" class="px-3.5 py-2 rounded-[var(--radius-sm)] text-xs font-semibold bg-[var(--surface-2)] hover:bg-[var(--surface-3)] text-[var(--text)]">
                                    Edit
                                </a>

                                <form id="delete-app-{{ $app->id }}" method="POST" action="{{ route('user.apps.destroy', $app->id) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <x-button
                                        variant="danger-soft"
                                        size="sm"
                                        x-data
                                        @click="$store.confirm.show({
                                            title: 'Hapus Aplikasi?',
                                            message: 'Aplikasi {{ addslashes($app->name) }} akan dihapus dari daftar Anda dan katalog publik.',
                                            confirmText: 'Ya, Hapus',
                                            variant: 'danger',
                                            onConfirm: () => document.getElementById('delete-app-{{ $app->id }}').submit()
                                        })"
                                    >
                                        Hapus
                                    </x-button>
                                </form>
                            </div>
                        </div>
                    </x-card>
                @endforeach
            </div>

            @if ($apps->hasPages())
                <div class="mt-6">{{ $apps->links() }}</div>
            @endif
        @endif
    </div>
@endsection


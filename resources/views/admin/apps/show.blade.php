@extends('layouts.admin')

@section('title', 'Detail Moderasi: ' . $app->name . ' — SAHAJA Store')
@section('heading', 'Detail & Moderasi Aplikasi')

@section('content')
    <div>
        <a href="{{ route('admin.apps.index') }}" class="text-xs font-semibold text-[var(--muted)] hover:text-[var(--accent)]">&larr; Kembali ke Daftar Aplikasi</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="lg:col-span-2 space-y-6">
            <x-card padding="p-6">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <x-badge :variant="$app->status">{{ str_replace('_', ' ', ucfirst($app->status)) }}</x-badge>
                            <x-badge>{{ $app->category_label }}</x-badge>
                            @if ($app->trashed())
                                <x-badge variant="danger">Soft Deleted</x-badge>
                            @endif
                        </div>
                        <h2 class="text-xl font-bold text-[var(--text)]">{{ $app->name }}</h2>
                        <p class="text-xs text-[var(--muted)] mt-0.5">Slug: {{ $app->slug }} · Versi: {{ $app->version ?: '-' }} · Ukuran: {{ $app->size_mb_display ?: '-' }}</p>
                    </div>
                </div>

                @if ($app->rejection_reason)
                    <div class="mb-4 p-3.5 rounded-[var(--radius-sm)] bg-red-500/10 border border-red-500/20 text-xs text-red-700 dark:text-red-300">
                        <strong>Alasan Moderasi Terakhir:</strong> {{ $app->rejection_reason }}
                    </div>
                @endif

                <div class="space-y-4 text-sm">
                    <div>
                        <div class="text-xs font-semibold uppercase text-[var(--muted)] mb-1">Link Download ({{ $app->download_source }})</div>
                        <a href="{{ $app->download_url }}" target="_blank" rel="noopener noreferrer" class="text-[var(--accent)] hover:underline break-all font-mono text-xs">
                            {{ $app->download_url }}
                        </a>
                    </div>

                    <div>
                        <div class="text-xs font-semibold uppercase text-[var(--muted)] mb-1">Deskripsi</div>
                        <div class="text-[var(--text-2)] whitespace-pre-line leading-relaxed">{{ $app->description }}</div>
                    </div>

                    @if (! empty($app->screenshots))
                        <div>
                            <div class="text-xs font-semibold uppercase text-[var(--muted)] mb-2">Screenshots</div>
                            <div class="flex gap-3 overflow-x-auto pb-2">
                                @foreach ($app->screenshots as $shot)
                                    <a href="{{ $shot }}" target="_blank" rel="noopener noreferrer" class="shrink-0">
                                        <img src="{{ $shot }}" alt="Screenshot" class="h-36 rounded-lg border border-[var(--border)] object-cover">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </x-card>

            {{-- Moderation History --}}
            <x-card padding="p-6">
                <h3 class="text-sm font-bold text-[var(--text)] mb-4">Riwayat Moderasi</h3>
                @if ($app->moderationLogs->isEmpty())
                    <p class="text-xs text-[var(--muted)]">Belum ada riwayat moderasi untuk aplikasi ini.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($app->moderationLogs->sortByDesc('created_at') as $log)
                            <div class="p-3 rounded-[var(--radius-sm)] bg-[var(--surface-2)] text-xs space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold uppercase text-[var(--text)]">{{ str_replace('_', ' ', $log->action) }}</span>
                                    <span class="text-[var(--muted)]">{{ $log->created_at->format('d M Y H:i') }}</span>
                                </div>
                                <div class="text-[var(--muted)]">Admin: {{ $log->admin?->name ?? '-' }}</div>
                                @if ($log->reason)
                                    <div class="text-[var(--text-2)]">Alasan: {{ $log->reason }}</div>
                                @endif
                                @if (in_array($log->action, ['rejected', 'taken_down']))
                                    <div class="{{ $log->notified_email ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                                        Email TempMail: {{ $log->notified_email ? 'Terkirim' : 'Gagal (' . ($log->email_error ?: 'unknown') . ')' }}
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-card>
        </div>

        {{-- Action Sidebar --}}
        <div class="space-y-6">
            <x-card padding="p-6" class="space-y-3">
                <h3 class="text-sm font-bold text-[var(--text)] mb-2">Aksi Moderasi</h3>

                @if ($app->status !== 'approved' && ! $app->trashed())
                    <form id="approve-form-{{ $app->id }}" method="POST" action="{{ route('admin.apps.approve', $app->id) }}">
                        @csrf
                        <x-button
                            variant="success"
                            class="w-full"
                            x-data
                            @click="$store.confirm.show({
                                title: 'Setujui Aplikasi?',
                                message: 'Aplikasi {{ addslashes($app->name) }} akan langsung tampil di katalog publik SAHAJA Store.',
                                confirmText: 'Ya, Setujui',
                                variant: 'primary',
                                onConfirm: () => document.getElementById('approve-form-{{ $app->id }}').submit()
                            })"
                        >
                            Setujui (Approve)
                        </x-button>
                    </form>
                @endif

                @if ($app->status === 'pending')
                    <x-button
                        variant="secondary"
                        class="w-full"
                        x-data
                        @click="$dispatch('open-moderation-reject-{{ $app->id }}')"
                    >
                        Tolak (Reject) + Email
                    </x-button>
                @endif

                @if ($app->status === 'approved')
                    <x-button
                        variant="danger-soft"
                        class="w-full"
                        x-data
                        @click="$dispatch('open-moderation-takedown-{{ $app->id }}')"
                    >
                        Turunkan (Take Down) + Email
                    </x-button>
                @endif

                @if (in_array($app->status, ['rejected', 'taken_down']) || $app->trashed())
                    <form id="restore-form-{{ $app->id }}" method="POST" action="{{ route('admin.apps.restore', $app->id) }}">
                        @csrf
                        <x-button
                            variant="soft"
                            class="w-full"
                            x-data
                            @click="$store.confirm.show({
                                title: 'Pulihkan Aplikasi?',
                                message: 'Aplikasi {{ addslashes($app->name) }} akan dipulihkan ke status Approved.',
                                confirmText: 'Ya, Pulihkan',
                                variant: 'primary',
                                onConfirm: () => document.getElementById('restore-form-{{ $app->id }}').submit()
                            })"
                        >
                            Pulihkan (Restore)
                        </x-button>
                    </form>
                @endif

                <div class="pt-3 border-t border-[var(--border)]">
                    <form id="hard-delete-form-{{ $app->id }}" method="POST" action="{{ route('admin.apps.delete', $app->id) }}">
                        @csrf
                        @method('DELETE')
                        <x-button
                            variant="danger"
                            class="w-full"
                            x-data
                            @click="$store.confirm.show({
                                title: 'Hapus Permanen?',
                                message: 'Data aplikasi {{ addslashes($app->name) }} akan dihapus permanen dari database. Log moderasi tetap tersimpan untuk audit.',
                                confirmText: 'Ya, Hapus Permanen',
                                variant: 'danger',
                                onConfirm: () => document.getElementById('hard-delete-form-{{ $app->id }}').submit()
                            })"
                        >
                            Hapus Permanen
                        </x-button>
                    </form>
                </div>
            </x-card>

            <x-card padding="p-6" class="text-xs space-y-2">
                <h3 class="text-sm font-bold text-[var(--text)] mb-2">Info Pengunggah</h3>
                <div><span class="text-[var(--muted)]">Nama:</span> <strong class="text-[var(--text)]">{{ $app->user?->name ?? '-' }}</strong></div>
                <div><span class="text-[var(--muted)]">Username:</span> <span class="text-[var(--text)]">{{ $app->user?->username ? '@' . $app->user->username : '-' }}</span></div>
                <div><span class="text-[var(--muted)]">TempMail:</span> <span class="text-[var(--text)]">{{ $app->user?->sahaja_email ?: '-' }}</span></div>
                <div><span class="text-[var(--muted)]">Email:</span> <span class="text-[var(--text)]">{{ $app->user?->email ?: '-' }}</span></div>
                <div><span class="text-[var(--muted)]">Dikirim:</span> <span class="text-[var(--text)]">{{ $app->created_at->format('d M Y H:i') }}</span></div>
            </x-card>
        </div>
    </div>

    {{-- Reject Modal --}}
    <x-moderation-modal
        modal-id="reject-{{ $app->id }}"
        :action="route('admin.apps.reject', $app->id)"
        title="Tolak Aplikasi"
        :description="'Tolak aplikasi ' . $app->name . ' dan kirim notifikasi ke inbox TempMail pengunggah.'"
        confirm-text="Tolak & Kirim Email"
        variant="danger"
    />

    {{-- Takedown Modal --}}
    <x-moderation-modal
        modal-id="takedown-{{ $app->id }}"
        :action="route('admin.apps.takedown', $app->id)"
        title="Turunkan (Take Down) Aplikasi"
        :description="'Turunkan ' . $app->name . ' dari katalog publik dan kirim notifikasi ke inbox TempMail pengunggah.'"
        confirm-text="Turunkan & Kirim Email"
        variant="danger"
    />
@endsection


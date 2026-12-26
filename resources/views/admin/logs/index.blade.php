@extends('layouts.admin')

@section('title', 'Log Moderasi — SAHAJA Store')
@section('heading', 'Log Moderasi')

@section('content')
    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[var(--muted)] bg-[var(--surface-2)] border-b border-[var(--border)]">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">Aplikasi</th>
                        <th class="px-4 py-3">Aksi</th>
                        <th class="px-4 py-3">Admin</th>
                        <th class="px-4 py-3">Alasan</th>
                        <th class="px-4 py-3">Email TempMail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border)]">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-[var(--surface-2)]/50">
                            <td class="px-4 py-3 text-xs text-[var(--muted)] whitespace-nowrap">
                                {{ $log->created_at->format('d M Y H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($log->app)
                                    <a href="{{ route('admin.apps.show', $log->app->id) }}" class="font-semibold text-[var(--text)] hover:text-[var(--accent)]">
                                        {{ $log->app_name_snapshot ?: $log->app->name }}
                                    </a>
                                @else
                                    <span class="font-semibold text-[var(--muted)]">{{ $log->app_name_snapshot ?: '(Dihapus)' }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $variant = match ($log->action) {
                                        'approved', 'restored' => 'success',
                                        'rejected', 'taken_down', 'deleted' => 'danger',
                                        default => 'neutral',
                                    };
                                @endphp
                                <x-badge :variant="$variant">{{ str_replace('_', ' ', ucfirst($log->action)) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-xs text-[var(--text-2)]">
                                {{ $log->admin?->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-xs text-[var(--text-2)] max-w-xs">
                                {{ $log->reason ?: '—' }}
                            </td>
                            <td class="px-4 py-3 text-xs">
                                @if (in_array($log->action, ['rejected', 'taken_down']))
                                    @if ($log->notified_email)
                                        <x-badge variant="success">Terkirim</x-badge>
                                    @else
                                        <x-badge variant="warning">Gagal</x-badge>
                                        @if ($log->email_error)
                                            <div class="text-[11px] text-red-500 mt-1 max-w-[200px] truncate" title="{{ $log->email_error }}">{{ $log->email_error }}</div>
                                        @endif
                                    @endif
                                @else
                                    <span class="text-[var(--muted)]">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-[var(--muted)]">
                                Belum ada log moderasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    @if ($logs->hasPages())
        <div>{{ $logs->links() }}</div>
    @endif
@endsection


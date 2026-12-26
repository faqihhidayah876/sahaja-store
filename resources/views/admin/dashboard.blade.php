@extends('layouts.admin')

@section('title', 'Admin Dashboard — SAHAJA Store')
@section('heading', 'Dashboard')

@section('content')
    {{-- Stat Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <x-card padding="p-4">
            <div class="text-xs font-medium text-[var(--muted)]">Menunggu Moderasi</div>
            <div class="text-2xl font-bold text-amber-600 dark:text-amber-400 mt-1">{{ number_format($stats['pending']) }}</div>
            <a href="{{ route('admin.apps.index', ['status' => 'pending']) }}" class="text-xs text-[var(--accent)] hover:underline mt-2 inline-block">Lihat antrean &rarr;</a>
        </x-card>

        <x-card padding="p-4">
            <div class="text-xs font-medium text-[var(--muted)]">Disetujui (Publik)</div>
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400 mt-1">{{ number_format($stats['approved']) }}</div>
            <div class="text-xs text-[var(--muted)] mt-2">Total: {{ number_format($stats['total']) }} app</div>
        </x-card>

        <x-card padding="p-4">
            <div class="text-xs font-medium text-[var(--muted)]">Total Unduhan</div>
            <div class="text-2xl font-bold text-[var(--accent)] mt-1">{{ number_format($stats['downloads']) }}</div>
            <div class="text-xs text-[var(--muted)] mt-2">Ditolak/Turun: {{ number_format($stats['rejected'] + $stats['taken_down']) }}</div>
        </x-card>

        <x-card padding="p-4">
            <div class="text-xs font-medium text-[var(--muted)]">Pengguna SAHAJA ID</div>
            <div class="text-2xl font-bold text-[var(--text)] mt-1">{{ number_format($stats['users']) }}</div>
            <a href="{{ route('admin.users.index') }}" class="text-xs text-[var(--accent)] hover:underline mt-2 inline-block">Kelola user &rarr;</a>
        </x-card>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Disk Usage (i386-safe) --}}
        <x-card>
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-bold text-[var(--text)]">Penggunaan Disk Server</h2>
                    <p class="text-xs text-[var(--muted)]">{{ $disk['used_gb'] }} GB terpakai dari {{ $disk['total_gb'] }} GB (sisa {{ $disk['free_gb'] }} GB)</p>
                </div>
                <span class="text-sm font-bold {{ $disk['percent'] >= 85 ? 'text-red-500' : 'text-[var(--text)]' }}">
                    {{ $disk['percent'] }}%
                </span>
            </div>

            <div class="w-full h-3 rounded-full bg-[var(--surface-2)] overflow-hidden">
                <div class="h-full rounded-full transition-all {{ $disk['percent'] >= 85 ? 'bg-red-500' : ($disk['percent'] >= 70 ? 'bg-amber-500' : 'bg-[var(--accent)]') }}"
                     style="width: {{ min(100, max(0, $disk['percent'])) }}%"></div>
            </div>

            @if ($disk['percent'] >= 85)
                <p class="text-xs text-red-500 font-medium mt-3">
                    Peringatan: Kapasitas disk hampir penuh (&ge;85%). Bersihkan log atau file lama.
                </p>
            @endif
        </x-card>

        {{-- 7-Day Downloads Mini Chart (Lightweight pure HTML/CSS, zero JS overhead) --}}
        <x-card>
            <h2 class="text-sm font-bold text-[var(--text)] mb-1">Unduhan 7 Hari Terakhir</h2>
            <p class="text-xs text-[var(--muted)] mb-4">Agregasi harian dari tabel downloads</p>

            @if ($daily->isEmpty())
                <div class="py-8 text-center text-xs text-[var(--muted)]">Belum ada data unduhan dalam 7 hari terakhir.</div>
            @else
                @php $maxC = max(1, (int) $daily->max('c')); @endphp
                <div class="flex items-end gap-2 h-32 pt-4">
                    @foreach ($daily as $row)
                        @php $pct = max(8, (int) round(($row->c / $maxC) * 100)); @endphp
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end">
                            <span class="text-[10px] font-semibold text-[var(--text-2)]">{{ $row->c }}</span>
                            <div class="w-full max-w-[36px] rounded-t-md bg-[var(--accent)]/85 hover:bg-[var(--accent)] transition-colors"
                                 style="height: {{ $pct }}%"></div>
                            <span class="text-[10px] text-[var(--muted)]">{{ \Carbon\Carbon::parse($row->d)->format('d/m') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-card>
    </div>

    {{-- Pending Queue Quick Preview --}}
    <x-card padding="p-0" class="overflow-hidden">
        <div class="px-5 py-4 border-b border-[var(--border)] flex items-center justify-between">
            <h2 class="text-sm font-bold text-[var(--text)]">Antrean Moderasi Terbaru</h2>
            <a href="{{ route('admin.apps.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-[var(--accent)] hover:underline">Lihat semua</a>
        </div>

        @if ($pendingApps->isEmpty())
            <div class="p-8 text-center text-sm text-[var(--muted)]">Tidak ada aplikasi yang menunggu moderasi.</div>
        @else
            <div class="divide-y divide-[var(--border)]">
                @foreach ($pendingApps as $app)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <a href="{{ route('admin.apps.show', $app->id) }}" class="font-semibold text-sm text-[var(--text)] hover:text-[var(--accent)] truncate block">
                                {{ $app->name }}
                            </a>
                            <div class="text-xs text-[var(--muted)]">
                                {{ $app->category_short }} · oleh {{ $app->user?->username ? '@' . $app->user->username : ($app->user?->name ?? '-') }} · {{ $app->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <a href="{{ route('admin.apps.show', $app->id) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-[var(--accent-soft)] text-[var(--accent)] hover:bg-[var(--accent)] hover:text-white transition-colors shrink-0">
                            Tinjau
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </x-card>
@endsection


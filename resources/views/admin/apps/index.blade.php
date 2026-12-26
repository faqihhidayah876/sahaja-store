@extends('layouts.admin')

@section('title', 'Moderasi Aplikasi — SAHAJA Store')
@section('heading', 'Moderasi Aplikasi')

@section('content')
    {{-- Filter Bar --}}
    <x-card padding="p-4">
        <form method="GET" action="{{ route('admin.apps.index') }}" class="flex flex-col md:flex-row gap-3">
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama, slug, atau deskripsi..."
                class="input-base md:flex-1"
            >
            <select name="status" class="input-base md:w-44">
                <option value="">Semua Status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="approved" @selected($status === 'approved')>Approved</option>
                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                <option value="taken_down" @selected($status === 'taken_down')>Taken Down</option>
            </select>
            <select name="category" class="input-base md:w-40">
                <option value="">Semua Kategori</option>
                <option value="apk" @selected($cat === 'apk')>APK</option>
                <option value="exe" @selected($cat === 'exe')>EXE</option>
                <option value="zip" @selected($cat === 'zip')>ZIP</option>
                <option value="other" @selected($cat === 'other')>Other</option>
            </select>
            <div class="flex gap-2">
                <x-button type="submit">Filter</x-button>
                @if ($q || $status || $cat)
                    <a href="{{ route('admin.apps.index') }}" class="px-3.5 py-2 rounded-[var(--radius-sm)] text-sm font-semibold border border-[var(--border)] text-[var(--text-2)] hover:bg-[var(--surface-2)]">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </x-card>

    {{-- Apps Table --}}
    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[var(--muted)] bg-[var(--surface-2)] border-b border-[var(--border)]">
                    <tr>
                        <th class="px-4 py-3">Aplikasi</th>
                        <th class="px-4 py-3">Pengunggah</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Unduhan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border)]">
                    @forelse ($apps as $app)
                        <tr class="hover:bg-[var(--surface-2)]/50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[var(--text)]">{{ $app->name }}</div>
                                <div class="text-xs text-[var(--muted)]">{{ $app->slug }} {{ $app->version ? '· v' . ltrim($app->version, 'vV') : '' }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="font-medium text-[var(--text)]">{{ $app->user?->name ?? '-' }}</div>
                                <div class="text-[var(--muted)]">{{ $app->user?->sahaja_email ?: $app->user?->email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <x-badge>{{ $app->category_short }}</x-badge>
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :variant="$app->status">{{ str_replace('_', ' ', ucfirst($app->status)) }}</x-badge>
                            </td>
                            <td class="px-4 py-3 text-xs font-medium text-[var(--text-2)]">
                                {{ number_format($app->download_count) }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.apps.show', $app->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-[var(--accent-soft)] text-[var(--accent)] hover:bg-[var(--accent)] hover:text-white transition-colors">
                                    Detail &amp; Moderasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-[var(--muted)]">
                                Tidak ada aplikasi yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    @if ($apps->hasPages())
        <div>{{ $apps->links() }}</div>
    @endif
@endsection


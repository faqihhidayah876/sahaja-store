@extends('layouts.admin')

@section('title', 'Pengguna — SAHAJA Store')
@section('heading', 'Daftar Pengguna')

@section('content')
    <x-card padding="p-0" class="overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-[var(--muted)] bg-[var(--surface-2)] border-b border-[var(--border)]">
                    <tr>
                        <th class="px-4 py-3">Pengguna</th>
                        <th class="px-4 py-3">TempMail / Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Aplikasi</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[var(--border)]">
                    @forelse ($users as $user)
                        <tr class="hover:bg-[var(--surface-2)]/50">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[var(--text)]">{{ $user->name }}</div>
                                <div class="text-xs text-[var(--muted)]">{{ $user->username ? '@' . $user->username : 'ID: ' . $user->provider_user_id }}</div>
                            </td>
                            <td class="px-4 py-3 text-xs">
                                <div class="text-[var(--text)]">{{ $user->sahaja_email ?: '—' }}</div>
                                <div class="text-[var(--muted)]">{{ $user->email ?: '—' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($user->isAdmin())
                                    <x-badge variant="accent">Admin</x-badge>
                                @else
                                    <x-badge>User</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs font-semibold text-[var(--text-2)]">
                                {{ $user->apps_count }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($user->is_banned)
                                    <x-badge variant="danger">Banned</x-badge>
                                @else
                                    <x-badge variant="success">Aktif</x-badge>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-[var(--muted)]">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-sm text-[var(--muted)]">
                                Belum ada pengguna terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>

    @if ($users->hasPages())
        <div>{{ $users->links() }}</div>
    @endif
@endsection


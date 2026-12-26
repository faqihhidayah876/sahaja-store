@extends('layouts.app')

@section('title', 'Edit ' . $app->name . ' — SAHAJA Store')

@section('content')
    <div class="sahaja-container py-8 sm:py-10 max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('user.dashboard') }}" class="text-xs font-semibold text-[var(--muted)] hover:text-[var(--accent)]">&larr; Kembali ke Aplikasi Saya</a>
            <h1 class="text-2xl font-bold text-[var(--text)] mt-2">Edit Aplikasi</h1>
            @if ($app->status === 'approved')
                <p class="text-xs text-amber-600 dark:text-amber-400 mt-1">
                    Catatan: Jika Anda mengubah <strong>Link Download</strong> pada aplikasi yang sudah disetujui, status akan kembali ke <strong>Menunggu Moderasi</strong>.
                </p>
            @endif
        </div>

        <x-card padding="p-6 sm:p-8">
            <form method="POST" action="{{ route('user.apps.update', $app->id) }}" class="space-y-6">
                @csrf
                @method('PUT')
                @include('user._form', ['app' => $app])

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-[var(--border)]">
                    <a href="{{ route('user.dashboard') }}" class="px-4 py-2 rounded-[var(--radius-sm)] text-sm font-semibold border border-[var(--border)] text-[var(--text-2)] hover:bg-[var(--surface-2)]">
                        Batal
                    </a>
                    <x-button type="submit">Simpan Perubahan</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection


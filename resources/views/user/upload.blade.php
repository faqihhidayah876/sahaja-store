@extends('layouts.app')

@section('title', 'Unggah Aplikasi — SAHAJA Store')

@section('content')
    <div class="sahaja-container py-8 sm:py-10 max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('user.dashboard') }}" class="text-xs font-semibold text-[var(--muted)] hover:text-[var(--accent)]">&larr; Kembali ke Aplikasi Saya</a>
            <h1 class="text-2xl font-bold text-[var(--text)] mt-2">Unggah Aplikasi Baru</h1>
            <p class="text-sm text-[var(--muted)] mt-1">
                Kirim metadata dan tautan unduhan aplikasi. Kiriman akan masuk antrean moderasi admin sebelum tampil di katalog.
            </p>
        </div>

        <x-card padding="p-6 sm:p-8">
            <form method="POST" action="{{ route('user.apps.store') }}" class="space-y-6">
                @csrf
                @include('user._form', ['app' => null])

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-[var(--border)]">
                    <a href="{{ route('user.dashboard') }}" class="px-4 py-2 rounded-[var(--radius-sm)] text-sm font-semibold border border-[var(--border)] text-[var(--text-2)] hover:bg-[var(--surface-2)]">
                        Batal
                    </a>
                    <x-button type="submit">Kirim untuk Moderasi</x-button>
                </div>
            </form>
        </x-card>
    </div>
@endsection


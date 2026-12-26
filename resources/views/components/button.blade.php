@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-[var(--radius-sm)] transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed';
    $sizes = match ($size) {
        'sm' => 'px-3 py-1.5 text-xs',
        'lg' => 'px-5 py-3 text-sm',
        default => 'px-4 py-2 text-sm',
    };
    $variants = match ($variant) {
        'primary'   => 'bg-[var(--accent)] hover:bg-[var(--accent-hover)] text-white shadow-xs',
        'secondary' => 'bg-[var(--surface-2)] hover:bg-[var(--surface-3)] text-[var(--text)] border border-[var(--border)]',
        'soft'      => 'bg-[var(--accent-soft)] hover:bg-[var(--accent-soft-2)] text-[var(--accent)]',
        'danger'    => 'bg-red-600 hover:bg-red-700 text-white',
        'danger-soft' => 'bg-red-500/12 hover:bg-red-600 text-red-600 dark:text-red-400 hover:text-white',
        'success'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
        'ghost'     => 'hover:bg-[var(--surface-2)] text-[var(--text-2)]',
        default     => 'bg-[var(--accent)] hover:bg-[var(--accent-hover)] text-white',
    };
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "{$base} {$sizes} {$variants}"]) }}>
    {{ $slot }}
</button>


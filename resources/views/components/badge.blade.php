@props(['variant' => 'neutral'])

@php
    $classes = match ($variant) {
        'approved', 'success' => 'bg-emerald-500/12 text-emerald-700 dark:text-emerald-400 border-emerald-500/20',
        'pending', 'warning'  => 'bg-amber-500/12 text-amber-700 dark:text-amber-400 border-amber-500/20',
        'rejected', 'taken_down', 'danger' => 'bg-red-500/12 text-red-700 dark:text-red-400 border-red-500/20',
        'accent'              => 'bg-[var(--accent-soft)] text-[var(--accent)] border-transparent',
        default               => 'bg-[var(--surface-2)] text-[var(--text-2)] border-[var(--border)]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold border {$classes}"]) }}>
    {{ $slot }}
</span>


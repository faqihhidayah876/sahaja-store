@props(['name' => 'modal', 'title' => ''])

<div
    x-data="{ open: false }"
    x-on:open-modal-{{ $name }}.window="open = true"
    x-on:close-modal-{{ $name }}.window="open = false"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
>
    <div
        class="absolute inset-0 bg-black/60 backdrop-blur-[8px]"
        @click="open = false"
    ></div>

    <div class="relative modal-box w-full max-w-[580px] p-6 z-10">
        @if ($title)
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-[var(--text)]">{{ $title }}</h3>
                <button type="button" @click="open = false" class="p-1.5 rounded-lg hover:bg-[var(--surface-2)] text-[var(--muted)]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{ $slot }}
    </div>
</div>


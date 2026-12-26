@props([
    'modalId',
    'action',
    'title',
    'description' => '',
    'placeholder' => 'Tulis alasan moderasi yang jelas untuk pengunggah...',
    'confirmText' => 'Kirim & Konfirmasi',
    'variant' => 'danger',
])

<div
    x-data="{ open: false }"
    x-on:open-moderation-{{ $modalId }}.window="open = true"
    x-on:keydown.escape.window="open = false"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
>
    <div
        class="absolute inset-0 bg-black/60 backdrop-blur-[8px]"
        @click="open = false"
    ></div>

    <div class="relative modal-box w-full max-w-[540px] p-6 z-10">
        <div class="flex items-start justify-between gap-3 mb-3">
            <div>
                <h3 class="text-lg font-bold text-[var(--text)]">{{ $title }}</h3>
                @if ($description)
                    <p class="text-sm text-[var(--muted)] mt-1">{{ $description }}</p>
                @endif
            </div>
            <button type="button" @click="open = false" class="p-1.5 rounded-lg hover:bg-[var(--surface-2)] text-[var(--muted)]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ $action }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-[var(--text)] mb-1.5">
                    Alasan Moderasi <span class="text-red-500">*</span>
                </label>
                <textarea
                    name="reason"
                    rows="4"
                    required
                    maxlength="2000"
                    placeholder="{{ $placeholder }}"
                    class="input-base resize-y"
                ></textarea>
                <p class="text-xs text-[var(--muted)] mt-1.5">
                    Alasan ini akan ditampilkan di dashboard pengunggah dan dikirim via email TempMail.
                </p>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <x-button variant="secondary" @click="open = false">Batal</x-button>
                <x-button type="submit" :variant="$variant">{{ $confirmText }}</x-button>
            </div>
        </form>
    </div>
</div>


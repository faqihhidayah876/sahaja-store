@props([
    'label' => null,
    'name' => '',
    'hint' => null,
    'required' => false,
])

<div class="space-y-1.5">
    @if ($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-[var(--text)]">
            {{ $label }}
            @if ($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'input-base']) }}
    />

    @if ($hint)
        <p class="text-xs text-[var(--muted)]">{{ $hint }}</p>
    @endif

    @error($name)
        <p class="text-xs text-red-500 font-medium">{{ $message }}</p>
    @enderror
</div>


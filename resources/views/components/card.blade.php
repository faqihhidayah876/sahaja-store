@props(['padding' => 'p-5'])

<div {{ $attributes->merge(['class' => "surface-card {$padding}"]) }}>
    {{ $slot }}
</div>


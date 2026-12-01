@props([
    'variant' => 'default',
])

<span {{ $attributes->class(['badge', 'badge-' . $variant]) }}>
    {{ $slot }}
</span>

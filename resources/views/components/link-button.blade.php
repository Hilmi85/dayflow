@props(['href', 'variant' => 'primary', 'icon' => null])

@php
    $variants = [
        'primary' => 'bg-primary text-white shadow-sm hover:bg-primary-hover active:bg-primary-active',
        'secondary' => 'border border-line bg-surface-muted text-ink shadow-sm hover:bg-surface-subtle',
        'ghost' => 'bg-surface-muted text-ink-muted hover:bg-surface-subtle hover:text-ink',
        'danger' => 'border border-danger-line bg-danger-soft text-danger-soft-ink hover:bg-danger-line',
    ];
@endphp

<a
    href="{{ $href }}"
    {{ $attributes->merge([
        'class' => 'inline-flex min-h-8 items-center justify-center gap-1 rounded-md px-2 py-0 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:ring-offset-surface '.($variants[$variant] ?? $variants['primary']),
    ]) }}
>
    @if ($icon)
        <x-icon :name="$icon" class="h-3.5 w-3.5" />
    @endif
    {{ $slot }}
</a>

@props(['href', 'variant' => 'primary'])

@php($external = str_starts_with($href, 'http'))

<a
    href="{{ $href }}"
    @if ($external) target="_blank" rel="noopener" @endif
    {{ $attributes->class([
        'group inline-flex h-10 items-center gap-2 rounded-[3px] px-4 text-sm font-medium whitespace-nowrap transition-colors duration-150',
        'bg-ink text-paper hover:bg-grey-700' => $variant === 'primary',
        'border border-grey-300 bg-surface text-ink hover:border-ink' => $variant === 'secondary',
    ]) }}
>
    {{ $slot }}
    @if ($external)<span class="sr-only"> (opens in a new tab)</span>@endif
    <span aria-hidden="true" class="font-mono text-[15px] leading-none transition-transform duration-150 group-hover:translate-x-0.5">›</span>
</a>

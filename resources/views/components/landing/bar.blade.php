@props(['runtime', 'name', 'value', 'unit', 'share'])

{{-- The bar itself is drawn in dots (dots.js). The inner span is the fallback without WebGL. --}}
<div>
    <dt @class(['float-left font-semibold', 'in-php' => $runtime === 'php', 'in-rust' => $runtime === 'rust'])>{{ $name }}</dt>
    <dd>
        <span @class(['block text-right font-mono font-medium tabular-nums', 'in-php' => $runtime === 'php', 'in-rust' => $runtime === 'rust'])>{{ $value }} <span class="text-sm">{{ $unit }}</span></span>
        <span aria-hidden="true" data-dots="fill" data-dots-runtime="{{ $runtime }}" data-dots-share="{{ round($share, 4) }}" class="relative mt-1.5 block h-8">
            <span @class(['bar-fallback block h-full', 'bg-indigo' => $runtime === 'php', 'bg-rust' => $runtime === 'rust']) style="width: {{ round(100 * $share, 2) }}%"></span>
        </span>
    </dd>
</div>

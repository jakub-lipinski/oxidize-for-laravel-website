@props(['node', 'title', 'meta', 'on' => '', 'selected' => false])

<button
    type="button"
    data-flow-node="{{ $node }}"
    data-on="{{ $on }}"
    aria-pressed="{{ $selected ? 'true' : 'false' }}"
    aria-controls="flow-detail"
    {{ $attributes->class('flow-tile group relative flex w-full flex-col items-start rounded-[4px] border border-grey-300 bg-surface px-3 py-2.5 text-left transition-[border-color,background-color,box-shadow] duration-200 hover:border-grey-500 sm:px-4 sm:py-3') }}
>
    <span class="text-[13px] leading-5 font-medium text-ink sm:text-sm">{{ $title }}</span>
    <span class="mt-0.5 font-mono text-[10.5px] leading-4 text-grey-500 sm:text-[11px]">{{ $meta }}</span>
    {{ $slot }}
</button>

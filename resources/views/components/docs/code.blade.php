@props(['label', 'code', 'type' => 'shell'])

{{-- Every snippet has the same dark ground. Only the header takes the colour of its type: php, rust, nginx, env, json or shell. --}}
<div data-code-block translate="no" class="snippet" data-type="{{ $type }}">
    <div class="snippet-header">
        @switch ($type)
            @case('php')
                <x-art.php class="h-3.5 w-auto" />
                @break
            @case('rust')
                <x-art.rust class="size-[1.125rem]" />
                @break
            @case('nginx')
                {{-- From Simple Icons (CC0). --}}
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="size-4"><path d="M12 0L1.605 6v12L12 24l10.395-6V6L12 0zm6 16.59c0 .705-.646 1.29-1.529 1.29-.631 0-1.351-.255-1.801-.81l-6-7.141v6.66c0 .721-.57 1.29-1.274 1.29H7.32c-.721 0-1.29-.6-1.29-1.29V7.41c0-.705.63-1.29 1.5-1.29.646 0 1.38.255 1.83.81l5.97 7.141V7.41c0-.721.6-1.29 1.29-1.29h.075c.72 0 1.29.6 1.29 1.29v9.18H18z"/></svg>
                @break
            @case('env')
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="size-4"><path d="M1 4.5h7m4 0h3M1 11.5h3m4 0h7"/><circle cx="10" cy="4.5" r="2"/><circle cx="6" cy="11.5" r="2"/></svg>
                @break
            @case('json')
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="size-4"><path d="M6 1.5H4.5v5L2.5 8l2 1.5v5H6M10 1.5h1.5v5l2 1.5-2 1.5v5H10"/></svg>
                @break
            @default
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="size-4"><path d="m2 3.5 4.5 4.5L2 12.5M8 13h6"/></svg>
        @endswitch
        <span class="min-w-0 flex-1 py-2 wrap-anywhere">{{ $label }}</span>
        <button type="button" data-copy-code aria-label="Copy {{ $label }}" aria-live="polite">Copy</button>
    </div>
    <pre tabindex="0" aria-label="{{ $label }}"><code>{{ $code }}</code></pre>
</div>

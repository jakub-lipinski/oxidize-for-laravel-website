@props(['label', 'code'])

<div class="docs-code" data-code-block translate="no">
    <div class="flex items-center justify-between gap-3 border-b border-hairline bg-grey-50 pl-4">
        <span class="min-w-0 wrap-anywhere font-mono text-xs text-grey-600">{{ $label }}</span>
        <button type="button" class="min-h-11 shrink-0 cursor-pointer border-l border-hairline px-3 font-mono text-xs text-grey-600 hover:bg-surface hover:text-ink" data-copy-code aria-label="Copy {{ $label }}" aria-live="polite">Copy</button>
    </div>
    <pre tabindex="0" aria-label="{{ $label }}"><code>{{ $code }}</code></pre>
</div>

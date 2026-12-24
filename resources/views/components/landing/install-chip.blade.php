@php
    // The three commands of the quick start. All of them run in the PHP app.
    $commands = [
        'composer require' => ['jakub-lipinski/oxidize-for-laravel'],
        'php artisan' => ['oxidize:install', 'oxidize:dev'],
    ];
@endphp

{{-- A click anywhere on a line copies it. --}}
<div data-install {{ $attributes->class('install') }}>
    <span data-copy-status role="status" class="sr-only"></span>
    @foreach ($commands as $program => $arguments)
        @foreach ($arguments as $argument)
            <button type="button" data-copy-row data-copy="{{ $program }} {{ $argument }}" aria-label="Copy {{ $program }} {{ $argument }}" class="install-line">
                <span aria-hidden="true" class="text-orange select-none">$</span>
                <code translate="no" class="min-w-0 flex-1">{{ $program }} <span class="inline-block text-ink">{{ $argument }}</span></code>
                <svg viewBox="0 0 16 16" class="install-icon" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true">
                    <rect x="5.5" y="5.5" width="8" height="8" rx="1" />
                    <path d="M10.5 3.5v-1a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h1" />
                </svg>
                <svg viewBox="0 0 16 16" class="install-icon install-done" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="m3 8.5 3 3 7-7" /></svg>
            </button>
        @endforeach
    @endforeach
</div>

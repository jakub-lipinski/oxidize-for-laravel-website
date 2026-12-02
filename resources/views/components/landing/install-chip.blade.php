@php
    // The three commands of the quick start. All of them run in the PHP app; the last two
    // create and run the Rust app, so they carry the Rust marker.
    $commands = [
        'Add' => 'composer require jakub-lipinski/oxidize-for-laravel',
        'Set up' => 'php artisan oxidize:install',
        'Run' => 'php artisan oxidize:dev',
    ];
@endphp

<div data-install {{ $attributes->class('w-full max-w-[34rem] divide-y divide-hairline rounded-[3px] border border-grey-300 bg-surface') }}>
    @foreach ($commands as $runtime => $command)
        <div data-copy-row class="group/row grid grid-cols-[1fr_auto] sm:grid-cols-[auto_1fr_auto]">
            <span class="flex items-center gap-1.5 pt-2.5 pl-3 font-mono text-[11.5px] text-grey-500 sm:w-[4.4rem] sm:pt-0">
                <span aria-hidden="true" @class(['size-1.5 shrink-0 group-data-copied/row:hidden', 'bg-oxide' => ! $loop->first, 'border border-grey-400' => $loop->first])></span>
                <span class="group-data-copied/row:hidden">{{ $runtime }}</span>
                {{-- Confirmation replaces the label in place, so the row never changes width. --}}
                <span aria-hidden="true" class="hidden text-oxide-deep group-data-copied/row:inline">Copied</span>
            </span>
            <code class="col-span-2 row-start-2 block min-w-0 px-3 pt-1 pb-3 font-mono text-[12px] leading-5 text-ink [overflow-wrap:anywhere] sm:col-span-1 sm:col-start-2 sm:row-start-1 sm:py-2.5 sm:pr-3 sm:pl-1"><span aria-hidden="true" class="mr-1.5 text-grey-400 select-none">$</span>{{ $command }}</code>
            <button
                type="button"
                data-copy="{{ $command }}"
                aria-label="Copy the {{ strtolower($runtime) }} command"
                title="Copy" class="flex w-11 items-center justify-center pt-2.5 text-grey-500 transition-colors hover:bg-grey-50 hover:text-ink sm:border-l sm:border-hairline sm:pt-0 group-data-copied/row:text-oxide-deep"
            >
                <svg viewBox="0 0 16 16" class="size-4 group-data-copied/row:hidden" fill="none" stroke="currentColor" stroke-width="1.25" aria-hidden="true">
                    <rect x="5.5" y="5.5" width="8" height="8" rx="1" />
                    <path d="M10.5 3.5v-1a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1h1" />
                </svg>
                <svg viewBox="0 0 16 16" class="hidden size-4 text-oxide-deep group-data-copied/row:block" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path d="m3 8.5 3 3 7-7" />
                </svg>
            </button>
        </div>
    @endforeach
    <span data-copy-status role="status" class="sr-only"></span>
</div>

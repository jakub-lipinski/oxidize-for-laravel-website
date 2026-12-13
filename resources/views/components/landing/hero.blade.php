@php
    $benchmark = config('oxidize.search_benchmark');
    $throughput = number_format($benchmark['rust']['requests_per_second'] / $benchmark['php']['requests_per_second'], 1);
@endphp

<section aria-labelledby="hero-title" class="rule">
    <div class="grid grid-cols-12">
        <div class="col-span-12 px-4 pt-12 pb-12 sm:px-8 sm:pt-16 lg:col-span-6 lg:py-14 lg:pr-8 lg:pl-12">
            <h1 id="hero-title" class="headline">
                Oxidize for Laravel.
                <span class="tone">Run Laravel on PHP and Rust side by side.</span>
            </h1>

            <p class="mt-5 max-w-[34rem] text-base leading-7 text-grey-600">
                Serve selected routes with Laravel Rust next to your existing PHP app. Three commands create the Rust app, connect it to your database and sessions, and run both apps behind one URL. Users stay logged in across routes.
            </p>

            <div class="mt-8 flex flex-col items-start gap-4">
                <x-landing.install-chip />
                <div class="flex flex-wrap gap-2">
                    <x-landing.button :href="route('docs.show', 'quick-start', absolute: false)">Quick start</x-landing.button>
                    <x-landing.button :href="route('demo', absolute: false)" variant="secondary">Try live search</x-landing.button>
                </div>
            </div>

            <p class="mt-5 text-sm leading-6 text-grey-600">
                <a href="{{ route('demo', absolute: false) }}" class="group inline-flex items-start gap-2 hover:text-oxide-deep">
                    <svg viewBox="0 0 16 16" class="mt-1 size-4 shrink-0 text-grey-500 group-hover:text-oxide-deep" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" aria-hidden="true">
                        <path d="M2.5 13.5h11M4.5 13.5V9M8 13.5V4M11.5 13.5V6.5" />
                    </svg>
                    <span class="underline decoration-grey-300 underline-offset-4">Rust demo at <strong class="font-semibold text-oxide-deep">{{ $throughput }}×</strong> PHP <span class="whitespace-nowrap">throughput <span aria-hidden="true">›</span></span></span>
                </a>
            </p>
            <p class="mt-1 text-sm leading-6 text-grey-600">
                <a href="https://www.youtube.com/watch?v=M9oJVDYPWeI" target="_blank" rel="noopener" class="group inline-flex items-start gap-2 hover:text-oxide-deep">
                    <svg viewBox="0 0 16 16" class="mt-1 size-4 shrink-0 text-grey-500 group-hover:text-oxide-deep" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="8" cy="8" r="6.5" />
                        <path d="M6.75 5.75v4.5L10.5 8z" />
                    </svg>
                    <span class="underline decoration-grey-300 underline-offset-4">Watch Povilas Korop try Oxidize on one endpoint <span class="whitespace-nowrap">(Laravel Daily, 11 min) <span aria-hidden="true">›</span></span><span class="sr-only"> (opens in a new tab)</span></span>
                </a>
            </p>
        </div>

        {{-- The illustration gets its own cell, bounded by the frame's hairlines and grounded on an isometric dot grid. --}}
        <figure class="iso-dots relative col-span-12 flex items-center justify-center border-t border-hairline px-2 pt-10 pb-14 sm:px-8 lg:col-span-6 lg:border-t-0 lg:border-l lg:px-8 lg:pt-8 lg:pb-12">
            <x-art.iso-grid class="h-auto w-full max-w-[580px]" />
            <figcaption class="absolute bottom-4 left-4 flex items-center gap-4 font-mono text-[11.5px] text-grey-500 sm:left-6">
                <span class="sr-only">Legend:</span>
                <span class="flex items-center gap-1.5"><span aria-hidden="true" class="size-2.5 border border-grey-500 bg-surface"></span>PHP</span>
                <span class="flex items-center gap-1.5"><span aria-hidden="true" class="size-2.5 bg-oxide"></span>Rust</span>
            </figcaption>
        </figure>
    </div>
</section>

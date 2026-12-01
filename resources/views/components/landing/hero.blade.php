<section aria-labelledby="hero-title" class="rule">
    <div class="grid grid-cols-12">
        <div class="col-span-12 px-4 pt-12 pb-12 sm:px-8 sm:pt-16 lg:col-span-6 lg:py-14 lg:pr-8 lg:pl-12">
            <p class="micro inline-flex items-center gap-2 rounded-[2px] border border-hairline bg-surface px-2 py-1 text-grey-600">
                <span aria-hidden="true" class="size-1.5 rounded-full bg-oxide"></span>
                Early preview <span aria-hidden="true" class="text-grey-300">/</span> v0.1 in development
            </p>

            <h1 id="hero-title" class="headline mt-6">
                Oxidize for Laravel.
                <span class="tone">Move your Laravel app to Rust, one route at a time.</span>
            </h1>

            <p class="mt-5 max-w-[34rem] text-base leading-7 text-grey-600">
                Run Laravel PHP and Laravel for Rust side by side on the same domain, with the same database and the same logged-in users. Port the slow route and keep everything else.
            </p>

            <div class="mt-8 flex flex-col items-start gap-4">
                <x-landing.install-chip />
                <x-landing.button :href="config('oxidize.repo')">Star on GitHub</x-landing.button>
            </div>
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

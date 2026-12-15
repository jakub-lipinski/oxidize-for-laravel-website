<section aria-labelledby="cta-title" class="rule bg-linear-to-b from-paper via-surface to-paper">
    <div class="grid grid-cols-12 items-center gap-x-6 gap-y-12 px-4 py-16 sm:px-8 sm:py-24 lg:px-12">
        <div class="col-span-12 lg:col-span-7">
            <h2 id="cta-title" class="headline-2">Connect PHP and Rust <span class="tone">on your first route.</span></h2>
            <div class="mt-9 flex flex-col items-start gap-5">
                <x-landing.button :href="route('docs.show', 'quick-start', absolute: false)">Read the quick start</x-landing.button>
                <x-landing.install-chip />
            </div>
        </div>

        <div class="col-span-12 lg:col-span-5">
            <x-art.iso-grid
                id-prefix="iso-cta"
                :interactive="false"
                :cols="3"
                :routes="[['/', 'php'], ['/slow-route', 'rust'], ['/admin', 'php']]"
                title="Three routes, one of them moved to Rust"
                description="A row of three routes. The slow route in the middle runs on Laravel Rust, the others stay on PHP."
                class="mx-auto h-auto w-full max-w-[420px]"
            />
        </div>
    </div>
</section>

<section aria-labelledby="hero-title" class="night" data-ground="night">
    <div class="wrap pt-1 pb-14 sm:pb-20">
        <div class="part grid items-center gap-x-10 gap-y-12 pt-10 pb-14 sm:pt-16 sm:pb-20 md:grid-cols-[minmax(0,1fr)_17rem] lg:grid-cols-[minmax(0,1fr)_22rem] xl:grid-cols-[minmax(0,1fr)_30rem] xl:gap-x-8">
            <div>
                <h1 id="hero-title" class="display max-w-[13em]">Run Laravel on <span class="in-php">PHP</span> and <span class="in-rust">Rust</span> side by side</h1>

                <p class="lead mt-6">Move one slow route to Laravel Rust. The rest of your app stays in PHP, and users stay logged in on both.</p>

                <x-landing.install-chip class="mt-8 max-w-[33rem]" />

                <div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-4">
                    <a href="{{ route('docs.show', 'quick-start', absolute: false) }}" class="btn">Read the quick start</a>
                    <x-landing.film name="route" title="One slow route moves from PHP to Rust" class="inline-flex min-h-12 cursor-pointer items-center gap-2.5 text-base font-medium underline-offset-[5px] hover:underline">Watch a route move to Rust <span class="font-normal text-grey-600">0:27</span></x-landing.film>
                </div>
            </div>

            {{-- dots.js draws the two logos here in dots, one over the other. --}}
            <div data-dots="logos" aria-hidden="true" class="relative mx-auto aspect-4/3 w-full max-w-[26rem] md:max-w-none">
                <x-art.php class="hidden" />
                <x-art.rust class="hidden" />
            </div>
        </div>

        <ul role="list" class="part grid divide-y divide-hairline p-0 text-base leading-6 text-grey-600 lg:grid-cols-2 lg:divide-x lg:divide-y-0 [&_li]:flex [&_li]:items-start [&_li]:gap-3">
            <li class="cell py-5">
                <img src="/mentions/youtube-icon.png" alt="" width="20" height="20" class="mt-0.5 size-5 shrink-0">
                <span><a href="https://www.youtube.com/watch?v=M9oJVDYPWeI" target="_blank" rel="noopener" class="link text-ink">Povilas Korop tries Oxidize on one endpoint<span class="sr-only"> (opens in a new tab)</span></a> <span class="whitespace-nowrap">on Laravel Daily</span></span>
            </li>
            <li class="cell py-5">
                <svg viewBox="0 0 20 20" class="mt-0.5 size-5 shrink-0 text-orange" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true"><path d="M3 3.5h6.3l7.7 7.7-5.8 5.8L3 9.3z" /><circle cx="6.7" cy="7" r="1" fill="currentColor" stroke="none" /></svg>
                <span><a href="{{ config('oxidize.repo') }}/releases/tag/{{ config('oxidize.version') }}" target="_blank" rel="noopener" class="link text-ink">{{ config('oxidize.version') }} is out<span class="sr-only">, release notes (opens in a new tab)</span></a> and fixes file uploads in local development</span>
            </li>
        </ul>
    </div>
</section>

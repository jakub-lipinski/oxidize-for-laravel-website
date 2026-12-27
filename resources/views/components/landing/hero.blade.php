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

        <div class="part grid divide-y divide-hairline p-0 lg:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)] lg:divide-x lg:divide-y-0">
            <figure class="cell flex flex-col justify-between gap-8 sm:py-10">
                <blockquote cite="https://www.youtube.com/watch?v=M9oJVDYPWeI" class="max-w-[24em] text-2xl leading-[1.25] font-medium tracking-[-0.03em] text-pretty sm:text-[1.75rem]">
                    <p class="-indent-[0.42em]">“One useful package if you want to try out Laravel Rust in your Laravel PHP project without moving the full project.”</p>
                </blockquote>
                <figcaption class="flex flex-wrap items-center justify-between gap-x-8 gap-y-4">
                    <span class="flex items-center gap-3.5 leading-6">
                        <img src="/mentions/povilas-korop-portrait.webp" alt="" width="48" height="48" class="size-12 shrink-0">
                        <span><span class="block font-medium">Povilas Korop</span> <span class="block text-grey-600">Laravel Daily</span></span>
                    </span>
                    <a href="https://www.youtube.com/watch?v=M9oJVDYPWeI" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2.5 font-medium">
                        <img src="/mentions/youtube-icon.png" alt="" width="20" height="20" class="size-5 shrink-0">
                        <span class="link">Watch his video<span class="sr-only"> (opens in a new tab)</span></span>
                        <span class="text-grey-600"><span class="sr-only">Duration </span>11:34</span>
                    </a>
                </figcaption>
            </figure>

            <div class="cell flex flex-col justify-between gap-8 sm:py-10">
                <div>
                    <h2 class="text-xl leading-[1.25] font-medium tracking-[-0.03em] text-balance">Featured in the Laravel&nbsp;News newsletter, week 647</h2>
                    <p class="mt-3 max-w-[34rem] leading-7 text-pretty text-grey-600">My article on moving one slow route was among the week’s 20 most popular community links.</p>
                </div>
                <a href="https://laravel-news.com/community/got-one-slow-route-move-just-that-one-to-laravel-rust-20654" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center gap-2.5 self-start font-medium">
                    <img src="/mentions/laravel-news-icon.png" alt="" width="20" height="20" class="size-5 shrink-0">
                    <span class="link">Read it on Laravel News<span class="sr-only"> (opens in a new tab)</span></span>
                </a>
            </div>
        </div>
    </div>
</section>

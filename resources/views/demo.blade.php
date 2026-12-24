@php
    $benchmark = config('oxidize.search_benchmark');
    $metrics = [
        ['Requests per second', 'Higher is better', 'requests_per_second', 1, 'req/s'],
        ['p95 latency', 'Lower is better', 'p95_ms', 2, 'ms'],
    ];
    $runtimes = ['php' => 'Laravel PHP', 'rust' => 'Laravel Rust'];
@endphp

<x-site title="Live search demo · Oxidize for Laravel" description="Search the same 50,000-product catalog with Laravel on PHP and Rust. Compare live response times, throughput, and p95 latency." :canonical="rtrim(config('app.url'), '/').'/demo'">
    <main id="main" tabindex="-1">
        <section data-search-demo aria-labelledby="demo-title" class="night" data-ground="night">
            <div class="wrap pt-1 pb-14 sm:pb-20">
                <div class="part py-10 text-center sm:py-12">
                    <h1 id="demo-title" class="title">Search once, get two answers</h1>
                    <p class="lead mx-auto mt-5">Laravel PHP and Laravel Rust search the same 50,000 products in the same MySQL database.</p>

                    <form class="demo-form" action="{{ route('demo', absolute: false) }}" method="get" role="search" aria-label="Search both apps">
                        <svg viewBox="0 0 20 20" class="ml-3 size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.5" /><path d="m13 13 4 4" /></svg>
                        <label for="demo-query" class="sr-only">Product name</label>
                        <input type="search" id="demo-query" name="q" value="Bolt" maxlength="100" placeholder="Try Bolt…" autocomplete="off" spellcheck="false">
                        <button type="submit">Search</button>
                    </form>

                    <div class="mt-4 flex flex-wrap justify-center gap-2" data-demo-presets hidden>
                        @foreach (['Bolt', 'Drill bit', 'Clamp'] as $term)
                            <button type="button" class="demo-preset" data-demo-query="{{ $term }}">{{ $term }}</button>
                        @endforeach
                    </div>
                </div>

                <p data-demo-verdict aria-live="polite" class="part py-5 text-center text-xl leading-7 font-medium tracking-[-0.025em] sm:text-2xl sm:leading-8">Which app gives more answers?</p>

                <div class="part grid p-0 md:grid-cols-2">
                    @foreach ($runtimes as $runtime => $label)
                        <article data-demo-panel="{{ $runtime }}" data-demo-endpoint="{{ route('demo.search', $runtime, absolute: false) }}" class="window window-{{ $runtime }} demo-panel" aria-labelledby="demo-{{ $runtime }}">
                            <header class="flex items-end justify-between gap-4 lg:items-center">
                                <div class="flex flex-col items-start gap-3 lg:flex-row lg:items-center">
                                    <x-dynamic-component :component="'art.'.$runtime" @class(['h-8 w-auto shrink-0', 'lg:h-6' => $runtime === 'php']) />
                                    <h2 id="demo-{{ $runtime }}" class="text-xl font-semibold tracking-[-0.02em]">{{ $label }}</h2>
                                </div>
                                <p class="font-mono text-4xl leading-none font-medium tracking-[-0.06em] tabular-nums sm:text-[2.5rem]"><span class="sr-only">Live response </span><span data-demo-time>–</span><span class="ml-1.5 text-lg tracking-normal">ms</span></p>
                            </header>
                            <dl class="demo-figures">
                                <div>
                                    <dt>Answers in 100 ms</dt>
                                    <dd data-demo-answers>–</dd>
                                </div>
                                <div>
                                    <dt>Slowest answer</dt>
                                    <dd><span data-demo-slowest>–</span><span class="ml-1.5 text-lg tracking-normal">ms</span></dd>
                                </div>
                            </dl>
                            <div class="demo-results" data-demo-output aria-busy="false">
                                <p data-demo-status role="status">Search to see products.</p>
                                <ul data-demo-products class="demo-products"></ul>
                                <p data-demo-more hidden></p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <p class="part py-6 text-[15px] leading-6 text-pretty text-grey-600">The time at the top is one search, from this site to the app and back. Then each app gets the same search again and again for 100 milliseconds, and the slowest answer comes from those.</p>
            </div>
        </section>

        <div class="day" data-ground="day">
            <div class="wrap zone">
                <section id="benchmark" class="part pb-0" aria-labelledby="demo-benchmark">
                    <h2 id="demo-benchmark" class="title">The same search under load</h2>

                    <div class="bleed mt-10 grid divide-y divide-hairline border-t border-hairline sm:mt-14 lg:grid-cols-2 lg:divide-x lg:divide-y-0">
                        @foreach ($metrics as [$label, $direction, $key, $decimals, $unit])
                            <section aria-label="{{ $label }}" class="cell pb-10">
                                <h3 class="text-xl font-medium tracking-[-0.025em]">{{ $label }}</h3>
                                <p class="mt-0.5 text-base text-grey-600">{{ $direction }}</p>
                                <dl class="mt-5 grid gap-4">
                                    @foreach ($runtimes as $runtime => $name)
                                        <x-landing.bar :runtime="$runtime" :name="$name" :value="number_format($benchmark[$runtime][$key], $decimals)" :unit="$unit" :share="$benchmark[$runtime][$key] / max($benchmark['php'][$key], $benchmark['rust'][$key])" />
                                    @endforeach
                                </dl>
                            </section>
                        @endforeach
                    </div>

                    <div class="bleed border-t border-hairline px-(--gutter) py-6">
                        <p class="max-w-[44rem] text-[15px] leading-6 text-grey-600">Eight connections on an Apple M5, median of three 10-second runs. 95% of requests finished within the p95 time. <a href="{{ config('oxidize.repo') }}/blob/{{ config('oxidize.version') }}/examples/README.md#benchmark" target="_blank" rel="noopener" class="link text-ink">Hardware and full results<span class="sr-only"> (opens in a new tab)</span></a></p>
                    </div>
                </section>

                <section id="setup" class="part pb-0" aria-labelledby="demo-setup">
                    <h2 id="demo-setup" class="title max-w-[46rem]">Try it on a route of your own</h2>
                    <p class="lead mt-6">Run these in a Laravel 11, 12 or 13 app. You need Rust 1.99, Node.js and the Laravel Rust CLI.</p>

                    <div class="bleed mt-10 grid border-t border-hairline sm:mt-14 lg:grid-cols-2">
                        <div class="night grid">
                            <x-landing.install-chip class="content-center bg-transparent py-6 [&>button]:px-(--gutter)" />
                        </div>
                        <ul role="list" class="divide-y divide-hairline text-base leading-7 text-grey-600 [&_code]:font-mono [&_code]:text-[0.9em] [&_code]:text-ink [&_strong]:block [&_strong]:text-lg [&_strong]:font-medium [&_strong]:tracking-[-0.025em] [&_strong]:text-ink">
                            <li class="px-(--gutter) py-6"><strong>See who’s logged in</strong> Log in through PHP and open <code>/oxidize/whoami</code>. Rust shows the same user.</li>
                            <li class="px-(--gutter) py-6"><strong>Write a route</strong> Add it to <code>rust/src/routes/web.rs</code>. Every other URL still goes to PHP.</li>
                            <li class="px-(--gutter) py-6"><strong>Go live</strong> <code>oxidize:proxy</code> writes the rules for Caddy, Nginx or Traefik.</li>
                        </ul>
                    </div>

                    <div class="bleed flex flex-wrap items-center gap-x-6 gap-y-4 border-t border-hairline px-(--gutter) py-8">
                        <a href="{{ route('docs.show', 'quick-start', absolute: false) }}" class="btn">Read the quick start</a>
                        <a href="{{ route('docs.show', 'shop-demo') }}" class="link text-[17px] font-medium">Run this demo shop with Docker</a>
                    </div>
                </section>
            </div>
        </div>
    </main>
</x-site>

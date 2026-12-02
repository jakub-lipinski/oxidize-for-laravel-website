@php
    $benchmark = config('oxidize.search_benchmark');
    $repository = config('oxidize.repo');
    $version = config('oxidize.version');
    $benchmarks = [
        ['Requests per second', 'Higher is better', 'requests_per_second', 1, 'req/s'],
        ['p95 latency', 'Lower is better', 'p95_ms', 2, 'ms'],
    ];
    $providers = <<<'RUST'
        use oxidize_laravel::OxidizeServiceProvider;
        use oxidize_laravel::PhpAuthServiceProvider;

        // Inside Application::configure():
        .with_providers(|providers| {
            providers.add(OxidizeServiceProvider);
            providers.add(PhpAuthServiceProvider::<User>::new());
        })
        RUST;
    $routing = <<<'CADDY'
        @rust path /search /search/*
        handle @rust {
            reverse_proxy shop-rust:8000
        }

        handle {
            reverse_proxy shop-php:80
        }
        CADDY;
@endphp

<x-site title="Live search demo · Oxidize for Laravel" description="Search the same 50,000-product catalog with Laravel on PHP and Rust. Compare live response times, throughput, and p95 latency." :canonical="rtrim(config('app.url'), '/').'/demo'">
    <main id="main" tabindex="-1" class="rule demo">
        <section class="demo-intro" aria-labelledby="demo-title">
            <h1 id="demo-title" class="headline">Same search. Two Laravel runtimes.</h1>
            <p>Search 50,000 workshop products in PHP and Rust. Both use the same MySQL catalog and return up to 24 matches.</p>
        </section>

        <section data-search-demo aria-label="Live search" class="demo-live">
            <div class="demo-toolbar" data-demo-presets hidden>
                <span>Try in both</span>
                @foreach (['Bolt', 'Drill bit', 'Clamp'] as $term)
                    <button type="button" class="demo-preset" data-demo-query="{{ $term }}">{{ $term }}</button>
                @endforeach
            </div>

            <div class="demo-panels">
                @foreach (['php' => 'Laravel PHP', 'rust' => 'Laravel Rust'] as $runtime => $label)
                    <article data-demo-panel="{{ $runtime }}" class="demo-panel" aria-labelledby="demo-{{ $runtime }}">
                        <header>
                            <span class="demo-runtime-mark" aria-hidden="true">
                                <img
                                    src="{{ asset($runtime.'-logo.svg') }}"
                                    width="{{ $runtime === 'php' ? 24 : 32 }}"
                                    height="{{ $runtime === 'php' ? 13 : 32 }}"
                                    alt=""
                                >
                            </span>
                            <h2 id="demo-{{ $runtime }}">{{ $label }}</h2>
                        </header>

                        <form class="demo-form" action="{{ route('demo.search', $runtime, absolute: false) }}" method="get" role="search" aria-label="Search with {{ $label }}">
                            <label for="demo-{{ $runtime }}-query" class="sr-only">Product name on {{ $label }}</label>
                            <input type="search" id="demo-{{ $runtime }}-query" name="q" value="Bolt" maxlength="100" placeholder="Try Bolt…" autocomplete="off" spellcheck="false">
                            <button type="submit">Search</button>
                        </form>

                        <dl class="demo-readout" aria-describedby="demo-metrics-caption">
                            <div>
                                <dt>Live response</dt>
                                <dd><span data-demo-time>–</span> <small>ms</small></dd>
                            </div>
                            <div>
                                <dt>Throughput</dt>
                                <dd>{{ number_format($benchmark[$runtime]['requests_per_second'], 1) }} <small>req/s</small></dd>
                            </div>
                            <div>
                                <dt>p95 latency</dt>
                                <dd>{{ number_format($benchmark[$runtime]['p95_ms'], 2) }} <small>ms</small></dd>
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

            <p id="demo-metrics-caption" class="demo-caption">Live response measures the round trip from this site to each search endpoint. Throughput and p95 latency come from the <a href="#benchmark">benchmark with eight concurrent connections</a>. In that test, 95% of requests finished within the p95 time.</p>
        </section>

        <section id="benchmark" class="rule demo-section" aria-labelledby="demo-benchmark">
            <div class="demo-section-head">
                <h2 id="demo-benchmark" class="headline-2">Search under load</h2>
                <p>Median of three 10-second runs on an Apple M5 with Docker Compose and eight concurrent connections. Both endpoints returned the same 24 results for <code>Bolt</code>.</p>
            </div>
            <div class="demo-benchmarks">
                @foreach ($benchmarks as [$label, $direction, $key, $decimals, $unit])
                    <section class="demo-benchmark">
                        <h3>{{ $label }}</h3>
                        <p>{{ $direction }}</p>
                        <dl>
                            @foreach (['php' => 'PHP', 'rust' => 'Rust'] as $runtime => $name)
                                @php($value = $benchmark[$runtime][$key])
                                <div data-benchmark-runtime="{{ $runtime }}">
                                    <dt>{{ $name }}</dt>
                                    <dd>
                                        <span class="demo-meter" aria-hidden="true"><span style="--demo-fill: {{ 100 * $value / max($benchmark['php'][$key], $benchmark['rust'][$key]) }}%"></span></span>
                                        <span>{{ number_format($value, $decimals) }} <small>{{ $unit }}</small></span>
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </section>
                @endforeach
            </div>
            <p class="demo-caption"><a href="{{ $repository }}/blob/{{ $version }}/examples/README.md#benchmark">Hardware, full results, and how to reproduce the benchmark</a></p>
        </section>

        <section id="setup" class="rule demo-section" aria-labelledby="demo-setup">
            <div class="demo-section-head">
                <h2 id="demo-setup" class="headline-2">Give Rust one route</h2>
                <p>Keep PHP in charge of the catalog, login, and cart. Serve search through Laravel for Rust on the same domain.</p>
            </div>
            <ol class="demo-steps">
                <li class="docs-prose">
                    <div class="demo-step-copy">
                        <h3>Install Oxidize in both apps</h3>
                        <p>Add the Composer package to your PHP app and the crate to your Laravel for Rust app.</p>
                    </div>
                    <div class="demo-step-code">
                        <x-docs.code label="PHP · Shell" :code="'composer require jakub-lipinski/oxidize-for-laravel:^0.1.0'.PHP_EOL.'php artisan oxidize:install'" />
                        <x-docs.code label="Rust · Shell" code="cargo add oxidize-laravel@0.1.0 --features database-mysql" />
                    </div>
                </li>
                <li class="docs-prose">
                    <div class="demo-step-copy">
                        <h3>Connect the catalog and session</h3>
                        <p>Point Rust at the PHP app’s database. Register the bridge, then import the catalog models.</p>
                        <p>If search needs the signed-in user, pass your <code>User</code> model to the auth provider. Follow the <a href="{{ route('docs.show', 'quick-start') }}#configure-the-bridge">quick start</a> to match PHP’s session cookie and encryption settings.</p>
                    </div>
                    <div class="demo-step-code">
                        <x-docs.code label="Rust · Application builder" :code="$providers" />
                        <x-docs.code label="Rust · Import catalog models" code="laravel oxidize:import categories products" />
                    </div>
                </li>
                <li class="docs-prose">
                    <div class="demo-step-copy">
                        <h3>Route search to Rust</h3>
                        <p>Register the search handler in Rust. In Caddy, forward <code>/search</code> and its subpaths to Rust and send the other paths to PHP.</p>
                        <p><a href="{{ $repository }}/blob/{{ $version }}/examples/shop-rust/src/http/handlers/search.rs">See the demo search handler</a> or <a href="{{ route('docs.show', 'shop-demo') }}">run the full workshop shop locally</a>.</p>
                    </div>
                    <div class="demo-step-code">
                        <x-docs.code label="Rust · Web routes" code='route.get("/search", search::index);' />
                        <x-docs.code label="Caddy · Reverse proxy" :code="$routing" />
                    </div>
                </li>
            </ol>
        </section>
    </main>
</x-site>

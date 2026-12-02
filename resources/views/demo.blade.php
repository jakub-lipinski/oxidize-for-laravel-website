@php
    $benchmark = config('oxidize.search_benchmark');
    $repository = config('oxidize.repo');
    $version = config('oxidize.version');
    $benchmarks = [
        ['Requests per second', 'Higher is better', 'requests_per_second', 1, 'req/s'],
        ['p95 latency', 'Lower is better', 'p95_ms', 2, 'ms'],
    ];
    $install = <<<'SHELL'
        composer require jakub-lipinski/oxidize-for-laravel
        php artisan oxidize:install
        php artisan oxidize:dev
        SHELL;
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
                <p>Measured on December 1, 2026 on an Apple M5 using Docker Compose. Each value is the median of three 10-second runs with eight concurrent connections. Both endpoints returned the same guest results for <code>Bolt</code> from the same MySQL catalog.</p>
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
                <p>Try one Rust route in an existing Laravel 11, 12, or 13 app. You’ll need Rust 1.99 or later, Node.js, and the Laravel CLI for Rust. See the <a href="{{ route('docs.show', 'quick-start') }}#requirements">quick start requirements</a>.</p>
            </div>
            <ol class="demo-steps">
                <li class="docs-prose">
                    <div class="demo-step-copy">
                        <h3>Install Oxidize and start both apps</h3>
                        <p>Run these commands from your PHP app. The installer creates <code>./rust</code>, adds the crate and service providers, and writes <code>rust/oxidize.json</code> from your PHP configuration. <code>oxidize:dev</code> starts both apps behind one local URL.</p>
                    </div>
                    <div class="demo-step-code">
                        <x-docs.code label="PHP app · Shell" :code="$install" />
                    </div>
                </li>
                <li class="docs-prose">
                    <div class="demo-step-copy">
                        <h3>Check the session and add a route</h3>
                        <p>Open <code>/oxidize/health</code> on the URL printed by Artisan. Sign in through PHP on that same URL, then open <code>/oxidize/whoami</code> to check that Rust sees the same user.</p>
                        <p>Add a route inside <code>routes()</code> in <code>rust/src/routes/web.rs</code>. Open <code>/hello</code> on the shared URL. In development, Rust handles its own routes and forwards the rest to PHP.</p>
                    </div>
                    <div class="demo-step-code">
                        <x-docs.code label="Rust · Web routes" code='route.get("/hello", async || "Hello from Rust");' />
                    </div>
                </li>
                <li class="docs-prose">
                    <div class="demo-step-copy">
                        <h3>Generate proxy rules for production</h3>
                        <p>Run PHP and Rust as separate processes behind Caddy, Nginx, or Traefik. For Caddy with PHP-FPM, generate rules from the Rust routes using the command shown here. Set the upstreams for your server, then review the rules before reloading the proxy.</p>
                        <p>Run <code>php artisan oxidize:doctor</code> from the PHP app if you hit a configuration issue. See the <a href="{{ route('docs.show', 'deployment') }}">deployment guide</a> for the full setup.</p>
                    </div>
                    <div class="demo-step-code">
                        <x-docs.code label="PHP app · Shell" code="php artisan oxidize:proxy caddy --php-upstream=fastcgi://127.0.0.1:9000 --rust-upstream=http://127.0.0.1:8000" />
                    </div>
                </li>
            </ol>
            <p class="demo-caption">To try the full flow, <a href="{{ route('docs.show', 'shop-demo') }}">run the demo shop with Docker Compose</a>. Rust reads the PHP login and cart, checks the PHP CSRF token on quote requests, and queues them for a PHP worker to send the email.</p>
        </section>
    </main>
</x-site>

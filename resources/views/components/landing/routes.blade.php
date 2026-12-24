@php
    $routes = ['/search' => true, '/products' => true, '/login' => false, '/cart' => false, '/checkout' => false, '/admin' => false];
@endphp

<section id="how-it-works" aria-labelledby="how-title" class="part pb-0" data-routes>
    <h2 id="how-title" class="title max-w-[52rem]">Move one route. PHP keeps the rest.</h2>
    <p class="lead mt-6">Switch a route to Rust and watch its requests change lanes. In production your own proxy does this, with rules that Oxidize writes from your Rust routes.</p>

    <div class="mt-10 grid gap-x-16 gap-y-10 lg:mt-14 lg:grid-cols-[17rem_minmax(0,1fr)]">
        <div role="group" aria-label="Which app answers each route">
            @foreach ($routes as $route => $rust)
                <button type="button" role="switch" aria-checked="{{ $rust ? 'true' : 'false' }}" aria-label="Run {{ $route }} on Rust" data-dots-route="{{ $route }}" class="route">
                    {{ $route }}
                    <span class="route-state"><span data-route-runtime>{{ $rust ? 'Rust' : 'PHP' }}</span><span aria-hidden="true" class="route-track"></span></span>
                </button>
            @endforeach
        </div>

        <div class="relative min-h-[19rem] lg:min-h-0">
            <div data-dots="lanes" aria-hidden="true" class="absolute inset-x-0 inset-y-9"></div>
            <p class="absolute top-[calc(50%-4.25rem)] left-0 font-mono text-sm text-grey-600">yourapp.com</p>
            <p class="absolute top-0 right-0 text-right font-semibold in-php">Laravel PHP <span data-route-list="php" class="ml-2 hidden font-mono text-sm font-normal sm:inline"></span></p>
            <p class="absolute right-0 bottom-0 text-right font-semibold in-rust">Laravel Rust <span data-route-list="rust" class="ml-2 hidden font-mono text-sm font-normal sm:inline"></span></p>
        </div>
    </div>

    <dl class="bleed mt-14 grid divide-y divide-hairline border-t border-hairline md:grid-cols-3 md:divide-x md:divide-y-0 lg:mt-16">
        @foreach ([
            'Your URLs don’t change' => 'Both apps answer on one domain, so links, cookies and bookmarks keep working.',
            'PHP owns the database schema' => 'Rust works with the same MySQL, Postgres or SQLite tables and Redis. Migrations stay in PHP.',
            'Users stay logged in' => 'Rust reads the PHP session, the remember‑me cookie and Sanctum tokens.',
        ] as $term => $text)
            <div class="cell">
                <dt class="text-lg font-medium tracking-[-0.02em]">{{ $term }}</dt>
                <dd class="mt-1.5 text-base leading-7 text-pretty text-grey-600">{{ $text }}</dd>
            </div>
        @endforeach
    </dl>
</section>

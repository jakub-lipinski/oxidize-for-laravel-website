@php
    $featureGroups = [
        'Local setup' => [
            ['One-command setup', '<code translate="no">oxidize:install</code> uses the official Rust installer, adds the Oxidize crate and configures it for your PHP app.'],
            ['One URL in development', '<code translate="no">oxidize:dev</code> starts both apps. Rust handles its own routes and forwards the rest to PHP.'],
            ['Config from a manifest', 'Rust reads your resolved PHP config. Secrets stay in environment variables like <code translate="no">APP_KEY</code>.'],
            ['Skills for coding assistants', 'Claude Code, Codex and Cursor learn which app owns the schema and sessions, and which Oxidize API fits each task.'],
        ],
        'Across both apps' => [
            ['Shared sessions', 'Read PHP session data in Rust, such as a customer’s cart.'],
            ['Auth and CSRF', '<code translate="no">PhpAuth</code> recognizes users from PHP sessions and remember-me cookies, and <code translate="no">PhpSanctum</code> accepts the API tokens PHP issued. <code translate="no">PhpCsrf</code> accepts PHP form tokens.'],
            ['Cache, locks and rate limits', 'Read and write the PHP cache with PHP’s keys, and take the same <code translate="no">Cache::lock()</code> locks. <code translate="no">PhpThrottle</code> counts requests to both apps against the same <code translate="no">throttle</code> limit.'],
            ['Queue bridge', 'Dispatch a job from Rust and handle it in PHP, or the other way around. <code translate="no">oxidize:jobs</code> generates Rust builders for the jobs and broadcast events your PHP app already has.'],
        ],
        'Models and deployment' => [
            ['Model import', 'Generate typed <code translate="no">#[model]</code> structs from your existing schema.'],
            ['Shadow requests', '<code translate="no">oxidize.shadow</code> copies a PHP route’s GET requests to Rust after PHP answers. <code translate="no">oxidize:shadow</code> lists the routes whose answers differ.'],
            ['Production configs', '<code translate="no">oxidize:deploy</code> builds the Rust app and writes its Supervisor and systemd configs. <code translate="no">oxidize:proxy</code> turns your Rust route list into Nginx, Caddy or Traefik rules.'],
            ['Doctor with fixes', '<code translate="no">oxidize:doctor</code> checks keys, sessions, auth, queues and proxy routing, and tells you how to fix failures.'],
        ],
    ];
@endphp

<section id="features" aria-labelledby="features-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-12 sm:px-8 sm:py-16 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">Features</x-landing.label>

        <h2 id="features-title" class="headline-2 col-span-12 lg:col-span-9">What both apps have to agree on. <span class="tone">Oxidize handles it.</span></h2>

        <div class="col-span-12 mt-8 grid gap-6 md:grid-cols-3 lg:mt-10 lg:gap-8">
            @foreach ($featureGroups as $groupTitle => $features)
                <div class="min-w-0 border-t border-ink">
                    <h3 class="flex items-center gap-2.5 py-3 text-sm font-medium text-oxide-deep">
                        <span aria-hidden="true" class="size-1.5 shrink-0 bg-oxide"></span>
                        {{ $groupTitle }}
                    </h3>

                    <ul role="list" class="divide-y divide-hairline border-y border-hairline">
                        @foreach ($features as [$title, $description])
                            <li class="py-3">
                                <h4 class="text-base leading-6 font-medium tracking-[-0.01em] text-balance">{{ $title }}</h4>
                                <p class="mt-1 max-w-prose text-[15px] leading-6 wrap-break-word text-grey-600 [&_code]:rounded-[2px] [&_code]:bg-grey-100 [&_code]:px-1 [&_code]:py-0.5 [&_code]:font-mono [&_code]:text-[13px] [&_code]:text-ink">{!! $description !!}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

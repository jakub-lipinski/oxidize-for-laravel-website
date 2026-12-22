@php
    /* Each feature: title, one sentence, and the command or API that provides it. */
    $featureGroups = [
        'Local setup' => [
            ['One-command setup', 'Uses the official Rust installer, adds the Oxidize crate and configures it for your PHP app.', 'oxidize:install'],
            ['One URL in development', 'Starts both apps. Rust answers its own routes and forwards the rest to PHP.', 'oxidize:dev'],
            ['Config from a manifest', 'Rust reads your resolved PHP config. Secrets stay in environment variables like APP_KEY.', 'oxidize:manifest'],
            ['Skills for coding assistants', 'Claude Code, Codex and Cursor learn which app owns the schema and sessions, and which Oxidize API fits each task.', null],
        ],
        'Across both apps' => [
            ['Shared sessions', 'Read PHP session data in Rust, such as a customer’s cart.', 'PhpSession'],
            ['Auth and CSRF', 'Rust recognizes users logged in through PHP, their remember-me cookies, Sanctum tokens and PHP form tokens.', 'PhpAuth, PhpSanctum, PhpCsrf'],
            ['Cache, locks and rate limits', 'Both apps use the same cache keys, take the same locks and count requests against the same throttle limits.', 'PhpCache, PhpThrottle'],
            ['Queue bridge', 'Dispatch a job from Rust and handle it in PHP, or the other way around, including the jobs your PHP app already has.', 'oxidize:jobs'],
            ['AI conversations', 'Stream an answer from Rust in a chat that started in PHP, and go on in PHP afterwards.', 'PhpConversations'],
        ],
        'Migration and deployment' => [
            ['Model import', 'Generate typed Rust models from your existing schema.', 'oxidize:import'],
            ['Translations', 'Copy your PHP language files to Rust, with plural forms and validation messages.', 'oxidize:lang'],
            ['Shadow requests', 'Copy a PHP route’s GET requests to Rust and list the routes whose answers differ.', 'oxidize:shadow'],
            ['Production configs', 'Build the Rust app and write its Supervisor and systemd configs, plus Nginx, Caddy or Traefik rules.', 'oxidize:deploy, oxidize:proxy'],
            ['Doctor with fixes', 'Checks keys, sessions, auth, queues and proxy routing, and tells you how to fix failures.', 'oxidize:doctor'],
        ],
    ];
@endphp

<section id="features" aria-labelledby="features-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-12 sm:px-8 sm:py-16 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">Features</x-landing.label>

        <h2 id="features-title" class="headline-2 col-span-12 lg:col-span-9">What both apps have to agree on. <span class="tone">Oxidize handles it.</span></h2>

        <div class="col-span-12 mt-10 grid gap-x-8 gap-y-12 md:grid-cols-3 lg:mt-14 lg:gap-x-12">
            @foreach ($featureGroups as $groupTitle => $features)
                <div class="min-w-0">
                    <h3 class="flex items-center gap-2.5 border-b border-hairline pb-3 text-sm font-medium text-oxide-deep">
                        <span aria-hidden="true" class="size-1.5 shrink-0 bg-oxide"></span>
                        {{ $groupTitle }}
                    </h3>

                    <ul role="list" class="mt-6 space-y-7">
                        @foreach ($features as [$title, $description, $api])
                            <li>
                                <h4 class="text-base leading-6 font-medium tracking-[-0.01em] text-balance">{{ $title }}</h4>
                                <p class="mt-1 max-w-prose text-[15px] leading-6 text-pretty text-grey-600">{{ $description }}</p>
                                @if ($api)
                                    <p class="micro mt-2 text-grey-500" translate="no">{{ $api }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>

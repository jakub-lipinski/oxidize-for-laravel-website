@php
    // Connector geometry: centres of the 3-column and 2-column rows.
    $c1 = 'calc((100% - 2 * var(--gap)) / 6)';
    $c3 = 'calc(100% - (100% - 2 * var(--gap)) / 6)';
    $d1 = 'calc((100% - var(--gap)) / 4)';
    $d2 = 'calc(100% - (100% - var(--gap)) / 4)';

    $details = [
        'browser' => ['Browser', 'Your users visit one domain. URLs, cookies and bookmarks stay exactly as they are.'],
        'proxy' => ['Proxy', 'In production, your reverse proxy sends each path to one of the two apps, with rules generated from the Rust routes. In development, oxidize:dev does the same on one URL.'],
        'php' => ['Laravel PHP', 'Your existing app keeps serving login, cart, and every route outside the Rust matcher.'],
        'bridge' => ['Oxidize', 'Lets Rust read PHP sessions and auth, accept CSRF tokens issued by PHP, and pass queue jobs in both directions.'],
        'rust' => ['Laravel for Rust', 'A Laravel for Rust app that serves only the routes you have ported to it.'],
        'database' => ['MySQL / Postgres', 'PHP owns the shared schema. Rust can query application tables and read PHP session records through Oxidize. Keep failed-job and migration tables separate.'],
        'redis' => ['Redis', 'Both apps can use the same Redis instance. Oxidize can read PHP sessions and bridge queue messages with the configured prefixes.'],
    ];
@endphp

<section id="how-it-works" aria-labelledby="how-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-16 sm:px-8 sm:py-24 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">How it works</x-landing.label>

        <div class="col-span-12 lg:col-span-8">
            <h2 id="how-title" class="headline-2">One domain. <span class="tone">Two Laravel runtimes.</span></h2>
            <p class="mt-5 max-w-[38rem] text-base leading-7 text-grey-600">
                A proxy in front of both apps sends the routes you have ported to Rust and everything else to PHP. Both apps can read the same application data. Oxidize connects their sessions, authentication, and queues.
            </p>
        </div>

        <div data-flow data-active="rust" class="col-span-12 mt-12 grid grid-cols-12 gap-x-6 gap-y-8 lg:mt-16">
            {{-- Tiles --}}
            <div class="flow col-span-12 rounded-[4px] border border-hairline bg-paper bg-[radial-gradient(var(--color-grey-300)_1px,transparent_1px)] bg-size-[16px_16px] px-3 py-8 sm:px-8 sm:py-10 lg:col-span-8">
                <div class="mx-auto max-w-[36rem]">
                    <div class="grid grid-cols-3 gap-(--gap)">
                        <x-landing.flow-tile node="browser" title="Browser" meta="one domain" on="rust php" class="col-start-2" />
                    </div>
                    <div class="relative h-7" aria-hidden="true">
                        <span class="flow-seg left-1/2 top-0 h-full w-px" data-on="rust php"></span>
                    </div>
                    <div class="grid grid-cols-3 gap-(--gap)">
                        <x-landing.flow-tile node="proxy" title="Proxy" meta="routes by path" on="rust php" class="col-start-2" />
                    </div>

                    <div class="relative h-9" aria-hidden="true">
                        <span class="flow-seg left-1/2 top-0 h-1/2 w-px" data-on="rust php"></span>
                        <span class="flow-seg top-1/2 h-px" style="left: {{ $c1 }}; right: 50%" data-on="php"></span>
                        <span class="flow-seg top-1/2 h-px" style="left: 50%; right: {{ $c1 }}" data-on="rust"></span>
                        <span class="flow-seg top-1/2 bottom-0 w-px" style="left: {{ $c1 }}" data-on="php"></span>
                        <span class="flow-seg top-1/2 bottom-0 w-px" style="left: {{ $c3 }}" data-on="rust"></span>
                    </div>

                    <div class="grid grid-cols-3 gap-(--gap)">
                        <x-landing.flow-tile node="php" title="Laravel PHP" meta="existing app" on="php">
                            <span class="mt-2 flex flex-wrap gap-1">
                                @foreach (['/account', '/cart', '/admin'] as $route)
                                    <span class="rounded-[2px] border border-hairline bg-grey-50 px-1.5 font-mono text-[10.5px] leading-[18px] text-grey-600">{{ $route }}</span>
                                @endforeach
                            </span>
                        </x-landing.flow-tile>
                        <x-landing.flow-tile node="bridge" title="Oxidize" meta="bridge" selected class="flow-bridge border-oxide/60 bg-oxide-light/60 hover:border-oxide">
                            <span class="mt-2 flex flex-wrap gap-1">
                                @foreach (['sessions', 'auth', 'queues'] as $part)
                                    <span class="rounded-[2px] border border-oxide/25 bg-surface/70 px-1.5 font-mono text-[10.5px] leading-[18px] text-oxide-deep">{{ $part }}</span>
                                @endforeach
                            </span>
                        </x-landing.flow-tile>
                        <x-landing.flow-tile node="rust" title="Laravel for Rust" meta="ported routes" on="rust">
                            <span class="mt-2 flex flex-wrap gap-1">
                                <span class="rounded-[2px] border border-hairline bg-grey-50 px-1.5 font-mono text-[10.5px] leading-[18px] text-grey-600">/search</span>
                            </span>
                        </x-landing.flow-tile>
                    </div>

                    <div class="relative h-9" aria-hidden="true">
                        <span class="flow-seg top-0 h-1/2 w-px" style="left: {{ $c1 }}" data-on="php"></span>
                        <span class="flow-seg top-0 h-1/2 w-px" style="left: {{ $c3 }}" data-on="rust"></span>
                        <span class="flow-seg top-1/2 h-px" style="left: {{ $c1 }}; right: calc(100% - {{ $d1 }})" data-on="php"></span>
                        <span class="flow-seg top-1/2 h-px" style="left: {{ $d1 }}; right: calc(100% - {{ $d2 }})" data-on="rust php"></span>
                        <span class="flow-seg top-1/2 h-px" style="left: {{ $d2 }}; right: calc(100% - {{ $c3 }})" data-on="rust"></span>
                        <span class="flow-seg top-1/2 bottom-0 w-px" style="left: {{ $d1 }}" data-on="rust php"></span>
                        <span class="flow-seg top-1/2 bottom-0 w-px" style="left: {{ $d2 }}" data-on="rust php"></span>
                    </div>

                    <div class="grid grid-cols-2 gap-(--gap)">
                        <x-landing.flow-tile node="database" title="MySQL / Postgres" meta="same tables" on="rust php" />
                        <x-landing.flow-tile node="redis" title="Redis" meta="shared instance" on="rust php" />
                    </div>
                </div>
            </div>

            {{-- Route table and details --}}
            <div class="col-span-12 lg:col-span-4">
                <p id="route-table-label" class="micro text-grey-500">Route table</p>
                <p class="mt-1 text-sm leading-6 text-grey-600">Pick a rule to trace a request.</p>

                <div role="group" aria-labelledby="route-table-label" class="mt-4 border-t border-ink font-mono text-[13px]">
                    <div class="grid grid-cols-[minmax(0,2fr)_minmax(0,1fr)] border-b border-ink py-2 text-[11px] text-grey-500" aria-hidden="true">
                        <span class="pl-3">Path</span><span>Runtime</span>
                    </div>
                    @foreach ([['/search, /search/*', 'rust'], ['/*', 'php']] as [$path, $runtime])
                        <button
                            type="button"
                            data-flow-request="{{ $runtime }}"
                            aria-pressed="{{ $runtime === 'rust' ? 'true' : 'false' }}"
                            class="grid w-full grid-cols-[minmax(0,2fr)_minmax(0,1fr)] items-center border-b border-hairline py-3 text-left transition-colors hover:bg-grey-50 aria-pressed:bg-surface"
                        >
                            <span class="flex items-center gap-2 pl-3 pr-2 text-ink">
                                <span aria-hidden="true" class="flow-radio size-2.5 rounded-full border border-grey-400"></span>{{ $path }}
                            </span>
                            <span @class(['flex items-center gap-2', 'text-oxide-deep' => $runtime === 'rust', 'text-grey-600' => $runtime === 'php'])>
                                <span aria-hidden="true" @class(['size-2', 'bg-oxide' => $runtime === 'rust', 'border border-grey-400' => $runtime === 'php'])></span>{{ $runtime }}
                            </span>
                        </button>
                    @endforeach
                </div>

                <div id="flow-detail" aria-live="polite" class="mt-8 rounded-[4px] border border-hairline bg-surface p-5">
                    @foreach ($details as $node => [$title, $text])
                        <div data-flow-detail="{{ $node }}" @if ($node !== 'bridge') hidden @endif>
                            <p class="text-sm font-medium text-ink">{{ $title }}</p>
                            <p class="mt-1.5 text-sm leading-6 text-grey-600">{{ $text }}</p>
                        </div>
                    @endforeach
                    <p class="mt-4 border-t border-hairline pt-3 font-mono text-[11px] text-grey-500">Select any tile for details.</p>
                </div>
            </div>
        </div>
    </div>
</section>

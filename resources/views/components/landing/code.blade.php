@php
    // Each example pairs the code on both sides of the bridge.
    $examples = [
        'routing' => [
            'tab' => 'Routing',
            'summary' => 'Point the paths you have moved at the Rust app. Every other request keeps going to PHP.',
            'panes' => [
                ['label' => 'Proxy', 'file' => 'nginx.conf', 'code' => <<<'CODE'
                    location ~ ^/(search|api/products) {
                        proxy_pass http://127.0.0.1:8080;  # Laravel for Rust
                    }

                    location / {
                        try_files $uri $uri/ /index.php?$query_string;  # Laravel PHP
                    }
                    CODE],
                ['label' => 'Rust', 'file' => 'Laravel for Rust', 'code' => <<<'CODE'
                    // Only the routes you have moved live here
                    route.get("/search", search::index);
                    route.get("/search/suggest", search::suggest);
                    route.get("/api/products", products::index);
                    route.get("/api/products/{id}", products::show);
                    CODE],
            ],
        ],
        'auth' => [
            'tab' => 'Sessions & auth',
            'summary' => 'Users keep logging in on PHP. The Rust guard reads the same session cookie.',
            'panes' => [
                ['label' => 'PHP', 'file' => 'LoginController.php', 'code' => <<<'CODE'
                    // Your existing login, unchanged
                    if (Auth::attempt($credentials, remember: true)) {
                        $request->session()->regenerate();

                        return redirect()->intended('/search');
                    }
                    CODE],
                ['label' => 'Rust', 'file' => 'Laravel for Rust', 'code' => <<<'CODE'
                    // Rust routes behind the PHP session guard
                    route
                        .middleware(Authenticate::via::<PhpAuth<User>>())
                        .group(|route| {
                            route.get("/search", search::index);
                        });
                    CODE],
            ],
        ],
        'csrf' => [
            'tab' => 'CSRF',
            'summary' => 'A form rendered by PHP can post straight to a Rust endpoint.',
            'panes' => [
                ['label' => 'PHP', 'file' => 'search.blade.php', 'code' => <<<'CODE'
                    <form method="POST" action="/search/saved">
                        @csrf
                        <input name="query" value="{{ $query }}">
                        <button>Save search</button>
                    </form>
                    CODE],
                ['label' => 'Rust', 'file' => 'Laravel for Rust', 'code' => <<<'CODE'
                    // The @csrf token is checked against the PHP session
                    route
                        .middleware(Authenticate::via::<PhpAuth<User>>())
                        .group(|route| {
                            route.post("/search/saved", search::save);
                        });
                    CODE],
            ],
        ],
        'queues' => [
            'tab' => 'Queues',
            'summary' => 'Dispatch a job from Rust and handle it with a PHP class you already have.',
            'panes' => [
                ['label' => 'Rust', 'file' => 'Laravel for Rust', 'code' => <<<'CODE'
                    // Queue a job for the PHP app to handle
                    oxidize::to_php("orders.quote", json!({ "product_id": id }))
                        .dispatch()
                        .await?;
                    CODE],
                ['label' => 'PHP', 'file' => 'AppServiceProvider.php', 'code' => <<<'CODE'
                    // Map the job name to an existing PHP job
                    Oxidize::handle('orders.quote', SendQuoteRequest::class);
                    CODE],
            ],
        ],
        'models' => [
            'tab' => 'Models',
            'summary' => 'Generate typed Rust structs from the tables your migrations already created.',
            'panes' => [
                ['label' => 'PHP', 'file' => 'create_users_table.php', 'code' => <<<'CODE'
                    Schema::create('users', function (Blueprint $table) {
                        $table->id();
                        $table->string('name');
                        $table->string('email')->unique();
                        $table->timestamp('email_verified_at')->nullable();
                        $table->timestamps();
                    });
                    CODE],
                ['label' => 'Rust', 'file' => 'generated', 'code' => <<<'CODE'
                    #[model]
                    pub struct User {
                        pub id: u64,
                        pub name: String,
                        pub email: String,
                        pub email_verified_at: Option<DateTime>,
                        pub created_at: Option<DateTime>,
                        pub updated_at: Option<DateTime>,
                    }
                    CODE],
            ],
        ],
    ];

    // Small server-side highlighter: comments, strings, attributes, directives, variables, keywords, types.
    $highlight = function (string $code): string {
        $keywords = 'fn|pub|struct|let|use|await|return|if|function|new|class|location|proxy_pass|try_files|true|false';
        $pattern = '~(//[^\n]*|#(?!\[)[^\n]*|"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|#\[[^\]]*\]|@\w+|\$\w+|\b\w+!|\b(?:'.$keywords.')\b|\b[A-Z]\w*\b)~';

        return collect(preg_split($pattern, $code, -1, PREG_SPLIT_DELIM_CAPTURE))
            ->map(function (string $part, int $i) {
                $text = e($part);

                if ($i % 2 === 0) {
                    return $text;
                }

                $class = match (true) {
                    str_starts_with($part, '//'), str_starts_with($part, '# ') || $part === '#' => 'c',
                    str_starts_with($part, '"'), str_starts_with($part, "'") => 's',
                    str_starts_with($part, '$') => 'v',
                    ctype_upper($part[0]) => 't',
                    default => 'k',
                };

                return "<span class=\"{$class}\">{$text}</span>";
            })
            ->implode('');
    };
@endphp

<section id="examples" aria-labelledby="code-title" class="rule">
    <div class="grid grid-cols-12 gap-x-6 px-4 py-16 sm:px-8 sm:py-24 lg:px-12">
        <x-landing.label class="col-span-12 mb-5 lg:col-span-3 lg:mb-0 lg:pt-3">Examples</x-landing.label>

        <div class="col-span-12 lg:col-span-9">
            <h2 id="code-title" class="headline-2">Both sides of the bridge. <span class="tone">The Rust you add next to the PHP you keep.</span></h2>
        </div>

        <div class="col-span-12 mt-12 overflow-hidden rounded-[4px] border border-hairline bg-surface lg:mt-16">
            <div class="flex items-stretch justify-between border-b border-hairline">
                <div role="tablist" aria-label="Examples" data-tabs class="flex overflow-x-auto [scrollbar-width:none]">
                    @foreach ($examples as $key => $example)
                        <button
                            type="button"
                            role="tab"
                            id="tab-{{ $key }}"
                            aria-controls="panel-{{ $key }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            @unless ($loop->first) tabindex="-1" @endunless
                            class="relative shrink-0 border-r border-hairline px-4 py-3.5 text-sm whitespace-nowrap text-grey-600 transition-colors hover:bg-grey-50 hover:text-ink aria-selected:bg-surface aria-selected:font-medium aria-selected:text-ink aria-selected:after:absolute aria-selected:after:inset-x-0 aria-selected:after:-bottom-px aria-selected:after:h-0.5 aria-selected:after:bg-oxide sm:px-5"
                        >{{ $example['tab'] }}</button>
                    @endforeach
                </div>
                <p class="hidden shrink-0 items-center px-5 font-mono text-xs text-grey-500 md:flex">Preview API, names may change before v0.1</p>
            </div>

            @foreach ($examples as $key => $example)
                <div role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}" @unless ($loop->first) hidden @endunless>
                    <p class="border-b border-hairline bg-paper px-4 py-3 text-[15px] leading-6 text-grey-700 sm:px-6">{{ $example['summary'] }}</p>

                    <div class="grid lg:grid-cols-2">
                        @foreach ($example['panes'] as $pane)
                            <div data-code-block class="min-w-0 border-hairline max-lg:not-first:border-t lg:not-first:border-l">
                                <div class="flex items-center justify-between gap-4 px-4 pt-4 sm:px-6">
                                    <p class="flex min-w-0 items-center gap-2 font-mono text-xs text-grey-500">
                                        <span aria-hidden="true" @class([
                                            'size-2 shrink-0',
                                            'bg-oxide' => $pane['label'] === 'Rust',
                                            'border border-grey-400' => $pane['label'] !== 'Rust',
                                        ])></span>
                                        <span class="text-ink">{{ $pane['label'] }}</span>
                                        <span class="truncate">{{ $pane['file'] }}</span>
                                    </p>
                                    <button type="button" data-copy-code aria-label="Copy {{ $pane['label'] }} code" class="shrink-0 rounded-[2px] px-1.5 py-0.5 font-mono text-xs text-grey-500 transition-colors hover:bg-grey-100 hover:text-ink">Copy</button>
                                </div>
<pre class="overflow-x-auto px-4 pt-3 pb-6 font-mono text-[12.5px] leading-[1.7] text-grey-700 sm:px-6 sm:text-[13px] [&_.c]:text-grey-500 [&_.k]:text-oxide-deep [&_.s]:text-oxide [&_.t]:font-medium [&_.t]:text-ink [&_.v]:text-grey-800"><code>{!! $highlight($pane['code']) !!}</code></pre>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

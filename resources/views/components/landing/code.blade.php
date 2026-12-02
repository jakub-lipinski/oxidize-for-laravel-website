@php
    $csrfDirective = '@'.'csrf';

    // Each example pairs the code on both sides of the bridge.
    $examples = [
        'setup' => [
            'tab' => 'Setup',
            'summary' => 'Three commands in your PHP app. The Rust app lands in ./rust, already connected to your database and sessions.',
            'panes' => [
                ['label' => 'Shell', 'file' => 'PHP app', 'code' => <<<'CODE'
                    composer require jakub-lipinski/oxidize-for-laravel
                    php artisan oxidize:install
                    php artisan oxidize:dev

                    # INFO  Open http://127.0.0.1:8000
                    CODE],
                ['label' => 'Rust', 'file' => 'rust/src/routes/web.rs', 'code' => <<<'CODE'
                    // Added by oxidize:install
                    route.get("/oxidize/health", oxidize::health);
                    route.get("/oxidize/whoami", oxidize::whoami);

                    // Your first route. Everything else stays in PHP.
                    route.get("/search", search::index);
                    CODE],
            ],
        ],
        'routing' => [
            'tab' => 'Routing',
            'summary' => 'Add a route in Rust, then generate the proxy rules from the Rust route list. PHP serves the rest of the site.',
            'panes' => [
                ['label' => 'Shell', 'file' => 'PHP app', 'code' => <<<'CODE'
                    php artisan oxidize:proxy nginx \
                        --rust-upstream=http://127.0.0.1:8000 \
                        --output=deploy/nginx.conf
                    CODE],
                ['label' => 'Proxy', 'file' => 'deploy/nginx.conf excerpt', 'code' => <<<'CODE'
                    # Rust
                    location ~ "^(?:/search/?|/search/api/?)$" {
                        proxy_pass http://oxidize_rust;
                    }

                    # PHP
                    location / {
                        try_files $uri $uri/ /index.php?$query_string;
                    }
                    CODE],
            ],
        ],
        'auth' => [
            'tab' => 'Sessions & auth',
            'summary' => 'Users sign in on PHP. The Rust guard resolves the same user on protected routes.',
            'panes' => [
                ['label' => 'PHP', 'file' => 'LoginController.php', 'code' => <<<'CODE'
                    // Your existing login, unchanged
                    if (Auth::attempt($credentials, remember: true)) {
                        $request->session()->regenerate();

                        return redirect()->intended('/account');
                    }
                    CODE],
                ['label' => 'Rust', 'file' => 'Laravel for Rust', 'code' => <<<'CODE'
                    // Register PhpAuthServiceProvider::<User> first.
                    route
                        .get("/account", account::show)
                        .middleware(Authenticate::via::<PhpAuth<User>>());
                    CODE],
            ],
        ],
        'csrf' => [
            'tab' => 'CSRF',
            'summary' => 'A form rendered by PHP can post straight to a Rust endpoint.',
            'panes' => [
                ['label' => 'PHP', 'file' => 'search.blade.php', 'code' => <<<CODE
                    <form method="POST" action="/search/42/quote">
                        {$csrfDirective}
                        <button type="submit">Ask for a quote</button>
                    </form>
                    CODE],
                ['label' => 'Rust', 'file' => 'Laravel for Rust', 'code' => <<<'CODE'
                    route
                        .post("/search/{id}/quote", search::quote)
                        .without_middleware::<PreventRequestForgery>()
                        .middleware(PhpCsrf)
                        .middleware(Authenticate::via::<PhpAuth<User>>());
                    CODE],
            ],
        ],
        'queues' => [
            'tab' => 'Queues',
            'summary' => 'Dispatch a named message from Rust. The PHP worker passes the payload to its registered handler.',
            'panes' => [
                ['label' => 'Rust', 'file' => 'Laravel for Rust', 'code' => <<<'CODE'
                    // Queue a job for the PHP app to handle
                    oxidize_laravel::to_php("catalog.quote", json!({
                        "user_id": buyer.id,
                        "product_id": product.id,
                    }))
                        .dispatch()
                        .await?;
                    CODE],
                ['label' => 'PHP', 'file' => 'AppServiceProvider.php', 'code' => <<<'CODE'
                    use Oxidize\Facades\Oxidize;

                    // In AppServiceProvider::boot():
                    Oxidize::handle('catalog.quote', SendQuote::class);
                    CODE],
            ],
        ],
        'models' => [
            'tab' => 'Models',
            'summary' => 'Generate typed Rust structs from the tables your migrations already created.',
            'panes' => [
                ['label' => 'Shell', 'file' => 'Laravel for Rust app', 'code' => <<<'CODE'
                    laravel oxidize:import categories products
                    laravel oxidize:import categories products --check
                    CODE],
                ['label' => 'Rust', 'file' => 'models/product.rs excerpt', 'code' => <<<'CODE'

                    #[model(table = "products")]
                    pub struct Product {
                        pub id: u64,
                        pub category_id: u64,
                        pub sku: String,
                        pub name: String,
                        pub net_cents: u32,

                        #[belongs_to(foreign_key = "category_id", owner_key = "id")]
                        pub category: BelongsTo<super::category::Category>,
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
            <h2 id="code-title" class="headline-2">How the bridge looks in code.</h2>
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
                                    <button type="button" data-copy-code aria-live="polite" aria-label="Copy {{ $pane['label'] }} code" class="shrink-0 min-h-11 cursor-pointer rounded-[2px] px-2 font-mono text-xs text-grey-500 transition-colors hover:bg-grey-100 hover:text-ink">Copy</button>
                                </div>
<pre tabindex="0" aria-label="{{ $pane['file'] }}" class="overflow-x-auto px-4 pt-3 pb-6 font-mono text-[12.5px] leading-[1.7] text-grey-700 sm:px-6 sm:text-[13px] [&_.c]:text-grey-500 [&_.k]:text-oxide-deep [&_.s]:text-oxide [&_.t]:font-medium [&_.t]:text-ink [&_.v]:text-grey-800"><code>{!! $highlight($pane['code']) !!}</code></pre>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <a href="{{ route('docs.show', 'shop-demo') }}" class="col-span-12 mt-5 w-fit text-sm font-medium text-oxide-deep underline underline-offset-4 hover:text-ink">See the complete shop example</a>
    </div>
</section>

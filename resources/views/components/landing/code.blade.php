@php
    $csrfDirective = '@'.'csrf';

    // Each example pairs the code on both sides of the bridge.
    $examples = [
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
                ['label' => 'Rust', 'file' => 'rust/src', 'code' => <<<'CODE'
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
                ['label' => 'Rust', 'file' => 'rust/src', 'code' => <<<'CODE'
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
                ['label' => 'Rust', 'file' => 'rust/src', 'code' => <<<'CODE'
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
                ['label' => 'Shell', 'file' => 'rust/', 'code' => <<<'CODE'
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
        'routing' => [
            'tab' => 'Routing',
            'summary' => 'Add a route in Rust, then generate the proxy rules from the Rust route list. PHP serves the rest of the site.',
            'panes' => [
                ['label' => 'Shell', 'file' => 'your PHP app', 'code' => <<<'CODE'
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
        'setup' => [
            'tab' => 'Setup',
            'summary' => 'Three commands in your PHP app. The Rust app lands in ./rust, already connected to your database and sessions.',
            'panes' => [
                ['label' => 'Shell', 'file' => 'your PHP app', 'code' => <<<'CODE'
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
    ];

    // Small server-side highlighter: comments, strings, attributes, directives, variables, keywords, types.
    $highlight = function (string $code): string {
        $keywords = 'fn|pub|struct|let|use|await|return|if|function|new|class|location|proxy_pass|try_files|true|false';
        $pattern = '~((?<!:)//[^\n]*|#(?!\[)[^\n]*|"(?:\\\\.|[^"\\\\])*"|\'(?:\\\\.|[^\'\\\\])*\'|#\[[^\]]*\]|@\w+|\$\w+|\b\w+!|\b(?:'.$keywords.')\b|\b[A-Z]\w*\b)~';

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

<section id="examples" aria-labelledby="code-title" class="part pb-0">
    <h2 id="code-title" class="title max-w-[46rem]">What PHP stores, Rust can read</h2>
    <p class="lead mt-6">The two frameworks use the same tables, cookies and queues, but write them in different formats. Oxidize translates between them.</p>

    <div role="tablist" aria-label="Examples" data-tabs class="tabs bleed mt-10 sm:mt-12">
        @foreach ($examples as $key => $example)
            <button
                type="button"
                role="tab"
                id="tab-{{ $key }}"
                aria-controls="panel-{{ $key }}"
                aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                @unless ($loop->first) tabindex="-1" @endunless
            >{{ $example['tab'] }}</button>
        @endforeach
        <div class="tabs-on" aria-hidden="true">
            @foreach ($examples as $example)
                <span>{{ $example['tab'] }}</span>
            @endforeach
        </div>
    </div>

    @foreach ($examples as $key => $example)
        <div role="tabpanel" id="panel-{{ $key }}" aria-labelledby="tab-{{ $key }}" @unless ($loop->first) hidden @endunless>
            <p class="my-6 max-w-[44rem] text-[17px] leading-7 text-pretty text-grey-700">{{ $example['summary'] }}</p>

            <div class="snippets-light bleed grid [--snippet-pad:var(--gutter)] lg:min-h-[16rem] lg:grid-cols-2">
                @foreach ($example['panes'] as $pane)
                    @php($type = ['PHP' => 'php', 'Rust' => 'rust', 'Proxy' => 'nginx'][$pane['label']] ?? 'shell')
                    <x-docs.code :$type :label="($type === 'nginx' ? 'Nginx' : $pane['label']).' · '.$pane['file']" :code="new \Illuminate\Support\HtmlString($highlight($pane['code']))" />
                @endforeach
            </div>
        </div>
    @endforeach

    <a href="{{ route('docs.show', 'shop-demo') }}" class="link my-6 inline-block text-[17px] font-medium">See the complete shop example</a>
</section>

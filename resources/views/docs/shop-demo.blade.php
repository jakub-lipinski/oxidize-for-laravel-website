@php
    $repo = config('oxidize.repo');
    $version = config('oxidize.version');
    $source = $repo.'/blob/'.$version.'/examples';
    $start = "git clone --branch {$version} --depth 1 {$repo}.git\ncd oxidize-for-laravel/examples\ndocker compose up";
    $compare = <<<'CODE'
        curl -fsS 'http://localhost:8080/catalog/api?q=Bolt' > php.json &&
        curl -fsS 'http://localhost:8080/search/api?q=Bolt' > rust.json &&
        jq -se 'length == 2 and .[0] == .[1]' php.json rust.json
        CODE;
    $steps = [
        'login' => ['Sign in', 'POST /login', 'Laravel PHP', 'PHP signs the buyer in and sets the session cookie. Add a product to the cart on the PHP side.', 'Browser → Caddy → PHP', $source.'/shop-php/routes/web.php'],
        'search' => ['Search for Bolt', 'GET /search?q=Bolt', 'Laravel Rust', 'Rust finds the signed-in buyer through PhpAuth and reads the cart through PhpSession. It queries the same MySQL catalog and applies the trade account’s 15% discount to net prices.', 'Browser → Caddy → Rust → MySQL', $source.'/shop-rust/src/http/handlers/search.rs'],
        'quote' => ['Request a quote', 'POST /search/{id}/quote', 'Rust → PHP', 'Rust verifies the PHP CSRF token and queues catalog.quote in Redis. A PHP worker handles the message and sends the quote email to Mailpit.', 'Browser → Caddy → Rust → Redis → PHP worker → Mailpit', $source.'/shop-php/app/Messages/SendQuote.php'],
        'assistant' => ['Ask the assistant', 'POST /assistant/rust', 'Laravel Rust', 'Rust loads the conversation laravel/ai stored in PHP, searches the catalog with the buyer’s prices and streams the answer. It saves the turn in PHP’s format, so PHP can answer the next question.', 'Browser → Caddy → Rust → model and MySQL', $source.'/shop-rust/src/http/handlers/assistant.rs'],
    ];
@endphp

<x-docs.section id="request-walkthrough" :title="$article['sections']['request-walkthrough']">
    <p>Try the <a href="{{ route('demo') }}">live PHP and Rust search comparison</a>, then follow how the bundled shop handles login, search, quotes and an AI chat.</p>
    <div class="docs-trace">
        <div role="tablist" aria-label="Shop request steps" data-tabs class="tabs">
            @foreach ($steps as $key => [$name])
                <button type="button" role="tab" id="trace-tab-{{ $key }}" aria-controls="trace-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}">{{ $name }}</button>
            @endforeach
            <div class="tabs-on" aria-hidden="true">
                @foreach ($steps as [$name])
                    <span>{{ $name }}</span>
                @endforeach
            </div>
        </div>
        @foreach ($steps as $key => [$name, $request, $runtime, $description, $path, $link])
            <div role="tabpanel" tabindex="0" id="trace-{{ $key }}" aria-labelledby="trace-tab-{{ $key }}" @unless ($loop->first) hidden @endunless>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <code>{{ $request }}</code>
                    <span class="font-medium text-ink">{{ $runtime }}</span>
                </div>
                <p>{{ $description }}</p>
                <p class="border-t border-hairline pt-4 font-mono text-sm leading-6">{{ $path }}</p>
                <p><a href="{{ $link }}" target="_blank" rel="noopener">View source<span class="sr-only"> (opens in a new tab)</span></a></p>
            </div>
        @endforeach
    </div>
</x-docs.section>

<x-docs.section id="start-the-shop" :title="$article['sections']['start-the-shop']">
    <p>Install Docker with Compose, then run these commands. On first startup, PHP creates and seeds the MySQL catalog with 50,000 products.</p>
    <x-docs.code label="Shell · Docker Compose" :code="$start" />
    <ol>
        <li>Open <a href="http://localhost:8080" target="_blank" rel="noopener">the local shop<span class="sr-only"> (opens in a new tab)</span></a>. Sign in as <code>buyer@example.com</code> with <code>oxidize-demo</code>, then add a product to your cart.</li>
        <li>Open <a href="http://localhost:8080/search?q=Bolt" target="_blank" rel="noopener">Rust search for Bolt<span class="sr-only"> (opens in a new tab)</span></a>. The cart count follows you and net prices include the trade discount.</li>
        <li>Choose <strong>Ask for a quote</strong>. Open <a href="http://localhost:8025" target="_blank" rel="noopener">Mailpit<span class="sr-only"> (opens in a new tab)</span></a> to see the email sent by the PHP worker.</li>
        <li>Open <strong>Assistant</strong> and ask “Do you have bolts?”. Then choose <strong>Rust</strong> under the conversation and ask “Which one is the cheapest?”. The demo’s model is a small stand-in, so it needs no API key.</li>
    </ol>
    <p>For the retail view, sign in as <code>retail@example.com</code> with the same demo password. If port 8080 is busy, start with <code>SHOP_PORT=18082 docker compose up</code> and use port 18082.</p>
</x-docs.section>

<x-docs.section id="compare-responses" :title="$article['sections']['compare-responses']">
    <p>The PHP and Rust endpoints return the same catalog results for a guest. With the local stack running, use curl and jq to compare the JSON values. jq prints true when they match.</p>
    <x-docs.code label="Shell · Guest search" :code="$compare" />
    <p>The <a href="{{ $source }}/README.md#search-benchmark" target="_blank" rel="noopener">benchmark guide<span class="sr-only"> (opens in a new tab)</span></a> includes the measured results, hardware, and commands for reproducing them.</p>
</x-docs.section>

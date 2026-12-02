@php
    $dispatchToPhp = <<<'CODE'
        use oxidize_laravel::to_php;
        use serde_json::json;

        to_php("catalog.quote", json!({
            "user_id": buyer.id,
            "product_id": product.id,
        }))
        .dispatch()
        .await?;
        CODE;
    $registerPhp = <<<'CODE'
        use App\Messages\SendQuote;
        use Oxidize\Facades\Oxidize;

        // In AppServiceProvider::boot():
        Oxidize::handle('catalog.quote', SendQuote::class);
        CODE;
    $dispatchToRust = <<<'CODE'
        use Oxidize\Facades\Oxidize;

        Oxidize::toRust('search.reindex', ['category' => 'bolts']);
        CODE;
    $registerRust = <<<'CODE'
        // In the with_providers closure:
        providers.add(oxidize_laravel::from_php::<ReindexProducts>("search.reindex"));
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="rust-to-php" :title="$article['sections']['rust-to-php']">
    <p>Dispatch a named message from Rust. In PHP, register a handler with a <code>handle(array $payload)</code> method. The PHP worker runs the bridge job and passes the payload to that handler. In the shop, the handler looks up the buyer and product and sends a quote.</p>
    <x-docs.code label="Rust · Dispatch excerpt" :code="$dispatchToPhp" />
    <x-docs.code label="PHP · Register the handler" :code="$registerPhp" />
    <p>Run a PHP worker on the selected connection and queue. For the demo’s Redis configuration, the worker command is <code>php artisan queue:work redis</code>.</p>
</x-docs.section>

<x-docs.section id="php-to-rust" :title="$article['sections']['php-to-rust']">
    <p>Register a normal Rust job against a message name. Dispatch that name from PHP. Run <code>laravel queue:work oxidize</code> in the Rust app to process incoming messages.</p>
    <x-docs.code label="PHP · Dispatch excerpt" :code="$dispatchToRust" />
    <x-docs.code label="Rust · Register the job" :code="$registerRust" />
    <p>See the demo’s <a href="{{ $source }}/examples/shop-rust/src/jobs/reindex_products.rs"><code>ReindexProducts</code> job</a> for how the payload is deserialized.</p>
</x-docs.section>

<x-docs.section id="queue-storage" :title="$article['sections']['queue-storage']">
    <p>The <a href="{{ route('docs.show', 'configuration') }}">manifest</a> carries the queue settings. Rust sends to PHP’s default queue connection when it is <code>database</code> or <code>redis</code>. PHP-to-Rust messages use <code>rust_queue</code> in <code>config/oxidize.php</code>: the <code>oxidize_messages</code> table, created by the PHP package migration, or Redis. <code>OXIDIZE_PHP_QUEUE_CONNECTION</code> and <code>OXIDIZE_RUST_QUEUE_DRIVER</code> still override them. <code>oxidize:dev</code> runs the Rust worker, <code>laravel queue:work oxidize</code>, for you.</p>
    <p>Keep Rust’s native jobs and failed jobs separate from PHP’s. The demo sets <code>DB_QUEUE_FAILED_TABLE=oxidize_failed_jobs</code> on Rust. See the <a href="{{ $source }}/crates/oxidize-laravel/src/queue/mod.rs">queue configuration reference</a> for connection, queue, and table settings.</p>
</x-docs.section>

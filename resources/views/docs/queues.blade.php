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
    $generateJobs = <<<'CODE'
        php artisan oxidize:jobs "App\Jobs\SendWelcome" "App\Events\WalletBalanceUpdated"
        CODE;
    $dispatchExisting = <<<'CODE'
        use crate::php_jobs::send_welcome::SendWelcome;
        use crate::php_jobs::wallet_balance_updated::WalletBalanceUpdated;

        SendWelcome::new(user.id, "Ada")
            .delay(Duration::from_secs(30))
            .dispatch()
            .await?;

        WalletBalanceUpdated::new(42, 1500, -100, "entry_fee")
            .to_others(socket_id)
            .dispatch()
            .await?;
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
    <x-docs.code type="rust" label="Rust · Dispatch excerpt" :code="$dispatchToPhp" />
    <x-docs.code type="php" label="PHP · Register the handler" :code="$registerPhp" />
    <p>Run a PHP worker on the selected connection and queue. For the demo’s Redis configuration, the worker command is <code>php artisan queue:work redis</code>.</p>
</x-docs.section>

<x-docs.section id="existing-jobs" :title="$article['sections']['existing-jobs']">
    <p>A route you move to Rust often dispatches jobs or broadcasts events your PHP app already has. Generate a Rust builder for each class, and PHP’s worker runs them as if PHP had dispatched them, with no handler in between.</p>
    <x-docs.code label="Terminal · In the PHP app" :code="$generateJobs" />
    <p>The command writes <code>src/php_jobs/</code> in the Rust app. Add <code>mod php_jobs;</code> to <code>src/main.rs</code> once.</p>
    <x-docs.code type="rust" label="Rust · Dispatch excerpt" :code="$dispatchExisting" />
    <p>While generating, the command runs the class through Laravel’s own dispatcher, so <code>$tries</code>, <code>$backoff</code>, <code>$timeout</code>, the queue and <code>broadcastQueue</code> all come from PHP. Model parameters take the model’s key. Run the command again after you change a class. With <code>--check</code> in CI, it fails when a class changed since its builder was generated.</p>
    <p>Classes whose dispatch runs PHP code are refused with the reason, such as a constructor with code, a <code>tries()</code> method, or a unique or encrypted job. Queued mail and notifications aren’t supported yet. Dispatch those from PHP through a handler.</p>
</x-docs.section>

<x-docs.section id="horizon" :title="$article['sections']['horizon']">
    <p>When the PHP app runs Horizon, jobs Rust pushes to the Redis queue appear on its dashboard as pending, then completed or failed, as PHP’s own pushes do. Run <code>php artisan oxidize:manifest</code> after installing Horizon, so the manifest says where Horizon keeps its jobs. The jobs you generate with <code>oxidize:jobs</code> carry the tags of the models they hold.</p>
</x-docs.section>

<x-docs.section id="php-to-rust" :title="$article['sections']['php-to-rust']">
    <p>Register a normal Rust job against a message name. Dispatch that name from PHP. Run <code>laravel queue:work oxidize</code> in the Rust app to process incoming messages.</p>
    <x-docs.code type="php" label="PHP · Dispatch excerpt" :code="$dispatchToRust" />
    <x-docs.code type="rust" label="Rust · Register the job" :code="$registerRust" />
    <p>See the demo’s <a href="{{ $source }}/examples/shop-rust/src/jobs/reindex_products.rs" target="_blank" rel="noopener"><code>ReindexProducts</code> job<span class="sr-only"> (opens in a new tab)</span></a> for how the payload is deserialized.</p>
</x-docs.section>

<x-docs.section id="queue-storage" :title="$article['sections']['queue-storage']">
    <p>The <a href="{{ route('docs.show', 'configuration') }}">manifest</a> carries the queue settings. Rust sends to PHP’s default queue connection when it is <code>database</code> or <code>redis</code>. PHP-to-Rust messages use <code>rust_queue</code> in <code>config/oxidize.php</code>: the <code>oxidize_messages</code> table, which <code>oxidize:install</code> offers to create and <code>php artisan migrate</code> creates too, or Redis. Until the table exists, the Rust worker logs one warning and waits. <code>OXIDIZE_PHP_QUEUE_CONNECTION</code> and <code>OXIDIZE_RUST_QUEUE_DRIVER</code> still override them. <code>oxidize:dev</code> runs the Rust worker, <code>laravel queue:work oxidize</code>, for you.</p>
    <p>Keep Rust’s native jobs and failed jobs separate from PHP’s. The demo sets <code>DB_QUEUE_FAILED_TABLE=oxidize_failed_jobs</code> on Rust. See the <a href="{{ $source }}/crates/oxidize-laravel/src/queue/mod.rs" target="_blank" rel="noopener">queue configuration reference<span class="sr-only"> (opens in a new tab)</span></a> for connection, queue, and table settings.</p>
</x-docs.section>

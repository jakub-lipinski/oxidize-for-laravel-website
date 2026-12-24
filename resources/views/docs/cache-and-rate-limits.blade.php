@php
    $cache = <<<'CODE'
        use std::time::Duration;
        use oxidize_laravel::PhpCache;

        pub async fn index(cache: Inject<PhpCache>) -> laravel::Result<Json<Vec<String>>> {
            // The entry PHP reads with Cache::get('category-names')...
            let names: Vec<String> = cache
                .remember("category-names", Duration::from_secs(3600), async || {
                    Ok(Category::query().get().await?.into_iter().map(|category| category.name).collect())
                })
                .await?;

            Ok(Json(names))
        }
        CODE;
    $lock = <<<'CODE'
        use std::time::Duration;

        // The lock PHP takes with Cache::lock('wallet:42', 10)...
        let lock = cache.lock("wallet:42", Duration::from_secs(10))?;
        if lock.acquire().await? {
            // Credit the wallet. PHP can't take the lock meanwhile.
            lock.release().await?;
        }
        CODE;
    $throttle = <<<'CODE'
        use oxidize_laravel::{PhpLimit, PhpThrottle};

        // Route::middleware('throttle:60,1')
        route.get("/search", search::index).middleware(PhpThrottle::new(60, 1));

        // RateLimiter::for('api', fn ($request) => Limit::perMinute(60)->by($request->user()?->id ?: $request->ip()));
        route
            .get("/products", products::index)
            .middleware(PhpThrottle::named("api", PhpLimit::per_minute(60).by_user_or_ip()));
        CODE;
@endphp

<x-docs.section id="cache" :title="$article['sections']['cache']">
    <p>Take <code>Inject&lt;PhpCache&gt;</code> to read and write the PHP app’s cache with the keys PHP uses. Oxidize adds the cache prefix and the Redis prefix from <a href="{{ route('docs.show', 'configuration') }}">the manifest</a>.</p>
    <x-docs.code type="rust" label="Rust · Handler" :code="$cache" />
    <p><code>get</code>, <code>put</code>, <code>add</code>, <code>increment</code>, <code>forget</code>, <code>has</code> and <code>remember</code> behave like PHP’s <code>Cache</code> facade on your default store, and <code>cache.store("redis")</code> picks another one. Values use PHP’s <code>serialize()</code> format, so <code>Cache::get('category-names')</code> in PHP reads what Rust wrote.</p>
    <p>On the Rust side values go through JSON, into any type with <code>Serialize</code> and <code>Deserialize</code>. Laravel Rust models don’t derive <code>Deserialize</code>, so cache plain values or your own structs. Rust writes to the PHP cache only when your code calls a method that writes.</p>
</x-docs.section>

<x-docs.section id="locks" :title="$article['sections']['locks']">
    <p><code>cache.lock(name, duration)</code> takes the same lock as <code>Cache::lock()</code> in PHP, so a critical section that both apps run, such as crediting a wallet, runs in one of them at a time.</p>
    <x-docs.code type="rust" label="Rust · Handler excerpt" :code="$lock" />
    <p><code>release</code> frees the lock only for its owner. Hand <code>lock.owner()</code> to the other app and release it there with <code>restore_lock</code> or <code>Cache::restoreLock()</code>. Redis locks use the store’s <code>lock_connection</code>, which is <code>default</code> in a new app while the values live on <code>cache</code>, and database locks use the <code>cache_locks</code> table.</p>
</x-docs.section>

<x-docs.section id="rate-limits" :title="$article['sections']['rate-limits']">
    <p><code>PhpThrottle</code> is PHP’s <code>throttle</code> middleware on the PHP cache. It uses the same keys, counters and headers, so a client that sends 40 requests to PHP and 20 to Rust has used 60 of a shared limit.</p>
    <x-docs.code type="rust" label="Rust · Routes" :code="$throttle" />
    <p>For a named limiter, repeat the limits your PHP <code>RateLimiter::for()</code> returns. A 429 carries <code>Retry-After</code>, the <code>X-RateLimit-*</code> headers and PHP’s message. The counters live in <code>cache.limiter</code>, or the default store. <code>php artisan oxidize:doctor</code> checks that both apps use the same store and prefix.</p>
</x-docs.section>

<x-docs.section id="limits" :title="$article['sections']['limits']">
    <p>Only the <code>database</code> and <code>redis</code> stores can be shared. An entry holding a PHP object, such as an Eloquent model or a collection, can’t become a Rust type: cache <code>->toArray()</code> for entries both apps use, or read the raw value with <code>get_value</code>.</p>
    <p>Laravel Rust’s own <code>Throttle</code> counts with a different algorithm in the Rust cache, and PHP’s <code>throttleWithRedis()</code> counts differently too, so neither shares a limit. Both apps must see the same client IP, so trust the same proxies in both. <code>PhpThrottle</code> counts each IPv6 address on its own, as PHP does. Since Laravel Rust 0.5, its own <code>Throttle</code> counts a whole <code>/64</code> network as one client.</p>
</x-docs.section>

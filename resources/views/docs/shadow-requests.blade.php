@php
    $route = <<<'CODE'
        Route::get('/products/{product}', [ProductController::class, 'show'])
            ->middleware('oxidize.shadow');      // or oxidize.shadow:10 to copy 10% of requests
        CODE;
    $results = <<<'CODE'
        php artisan oxidize:shadow
        php artisan oxidize:shadow --json
        php artisan oxidize:shadow --reset
        CODE;
    $ignore = <<<'CODE'
        // config/oxidize.php
        'shadow' => [
            'url' => env('OXIDIZE_SHADOW_URL', 'http://127.0.0.1:8000'),
            'ignore' => ['generated_at', 'data.*.updated_at'],
            // ...
        ],
        CODE;
@endphp

<x-docs.section id="add" :title="$article['sections']['add']">
    <p>Before the proxy sends a route to Rust, let PHP keep answering it and copy its traffic to Rust. Add the <code>oxidize.shadow</code> middleware to the PHP route:</p>
    <x-docs.code type="php" label="PHP · routes/web.php" :code="$route" />
    <p>After PHP sends its response, the middleware sends the same <code>GET</code> request to the Rust app with the client’s cookies and <code>Authorization</code> header, so Rust sees the same user. It compares the status, a redirect’s target, JSON value by value, or else the whole body. The client only sees PHP’s response. Only <code>GET</code> and <code>HEAD</code> requests are copied. With PHP-FPM or FrankenPHP the copy happens after the client got its response.</p>
</x-docs.section>

<x-docs.section id="results" :title="$article['sections']['results']">
    <x-docs.code label="PHP app · Shell" :code="$results" />
    <p>The command lists each route with how many requests were compared, matched and differed, how many copies Rust didn’t answer, the average time PHP took, the average round trip to Rust, and the paths that differed last. It exits with 1 while any route has differences or errors. Mismatches are also logged with the paths that differ, and the <code>Oxidize\Events\ShadowCompared</code> event carries each result for your metrics.</p>
    <p>When a route has matched for long enough, <a href="{{ route('docs.show', 'routing') }}">generate the proxy rules</a> and remove the middleware.</p>
</x-docs.section>

<x-docs.section id="ignore" :title="$article['sections']['ignore']">
    <p>Fields that legitimately differ, such as timestamps, go in <code>oxidize.shadow.ignore</code> as dot paths with <code>*</code> for any segment. Values aren’t logged unless you set <code>OXIDIZE_SHADOW_LOG_VALUES=true</code>, since responses can hold personal data.</p>
    <x-docs.code type="php" label="PHP · config/oxidize.php" :code="$ignore" />
</x-docs.section>

<x-docs.section id="side-effects" :title="$article['sections']['side-effects']">
    <p>Copies carry a signed <code>X-Oxidize-Shadow</code> header. Rust doesn’t count them against <code>PhpThrottle</code> limits, doesn’t save PHP session changes and doesn’t touch a token’s <code>last_used_at</code>. A handler with other side effects, such as dispatching a job, can check <code>oxidize_laravel::shadow::is_shadow(&amp;request)</code>. A missing or invalid signature makes a copy an ordinary request.</p>
</x-docs.section>

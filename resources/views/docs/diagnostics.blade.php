@php
    $run = 'php artisan oxidize:doctor --rust-url=http://127.0.0.1:8000 --url=https://shop.example.com';
    $report = <<<'CODE'
          Manifest ....................................... FAIL
          rust/oxidize.json is stale: the PHP config changed since it was written.
          Fix: Run: php artisan oxidize:manifest (or php artisan oxidize:doctor --fix), then restart the Rust app.
          Session ........................................ FAIL
          The Rust app's APP_KEY is not the PHP app's APP_KEY, so it can't decrypt PHP cookies.
          Fix: Set APP_KEY in rust/.env (or the Rust process environment) to the PHP app's APP_KEY, then restart the Rust app.

           ERROR  7/9 passed.
        CODE;
    $environment = <<<'CODE'
        # PHP and Rust
        OXIDIZE_HANDSHAKE_SECRET=<the same random value in both apps>

        # Rust only
        OXIDIZE_HANDSHAKE_URL=http://127.0.0.1:8001/oxidize/handshake
        CODE;
@endphp

<x-docs.section id="run-doctor" :title="$article['sections']['run-doctor']">
    <p>Run the doctor in the PHP app while both apps are running. <code>oxidize:dev</code> is enough:</p>
    <x-docs.code label="PHP app · Shell" :code="$run" />
    <p>It checks the PHP app, the Rust toolchain and provider, whether the manifest is current, the shared database, a real session round trip (PHP writes a session and Rust reads it back), the auth bridge, the cache store and prefix, the queue bridge, the AI conversation tables when PHP has <code>laravel/ai</code>, the API token table when it has Sanctum, the proxy (a request to <code>/_oxidize/probe</code> through the public URL must reach Rust), and that the PHP and Rust versions match. Each failure comes with the exact fix:</p>
    <x-docs.code label="Report excerpt" :code="$report" />
    <p>Without <code>--rust-url</code>, the doctor uses <code>SERVER_PORT</code> from <code>rust/.env</code>. Without <code>--url</code>, it uses <code>APP_URL</code>. <code>--local</code> skips the checks that need the running apps.</p>
</x-docs.section>

<x-docs.section id="fix" :title="$article['sections']['fix']">
    <p><code>--fix</code> applies only local fixes and lists what it changed: it regenerates the manifest, registers a missing <code>OxidizeServiceProvider</code> in <code>rust/src/app.rs</code>, and writes Nginx and Caddy configs to <code>rust/proxy/</code>. It never touches a server. Rebuild and restart the Rust app afterwards.</p>
</x-docs.section>

<x-docs.section id="rust-doctor" :title="$article['sections']['rust-doctor']">
    <p>The Rust app has a doctor too, <code>laravel oxidize:doctor</code>. It compares its configuration with the PHP app through a signed handshake that answers only loopback requests in <code>local</code> or <code>testing</code>. Set the same secret of at least 32 characters in both apps:</p>
    <x-docs.code type="env" label="PHP and Rust · Local environment" :code="$environment" />
    <p>It reports the key and cipher, the session store and cookie, Redis prefixes, both queue directions, the migration history table, and a stale manifest.</p>
</x-docs.section>

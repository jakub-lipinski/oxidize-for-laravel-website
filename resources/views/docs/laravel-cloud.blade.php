@php
    $manifest = <<<'CODE'
        php artisan oxidize:manifest --path=/tmp/oxidize.json && cat /tmp/oxidize.json
        CODE;
    $check = <<<'CODE'
        php artisan oxidize:manifest --check --path=rust/oxidize.production.json || true
        CODE;
    $environment = <<<'CODE'
        APP_KEY=<the PHP app's key>
        APP_URL=https://example.com
        OXIDIZE_MANIFEST=oxidize.production.json
        OXIDIZE_REDIS_URL=${REDIS_URL}
        SESSION_DRIVER=cookie
        CACHE_STORE=memory
        QUEUE_CONNECTION=sync
        CODE;
    $worker = <<<'CODE'
        // The paths your Rust app serves. `php artisan oxidize:proxy caddy` lists them.
        const rust = [/^\/search(\/|$)/];

        export default {
            async fetch(request) {
                const url = new URL(request.url);
                if (!rust.some((path) => path.test(url.pathname))) {
                    return fetch(request);
                }

                const headers = new Headers(request.headers);
                headers.set('X-Forwarded-Host', url.host);
                url.hostname = 'rust.example.com';

                return fetch(new Request(new Request(url, request), { headers, redirect: 'manual' }));
            },
        };
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="two-applications" :title="$article['sections']['two-applications']">
    <p>Laravel Cloud runs both frameworks, but each Cloud application has one runtime and its own domain. An app with Oxidize becomes two Cloud applications from <a href="https://laravel.com/cloud/docs/monorepos">one repository</a>, and a Cloudflare Worker sends the Rust paths to the second one.</p>
    <div class="docs-note"><strong>Try it on a staging environment first.</strong> We tested this setup locally with Cloud’s settings and a stand-in for its edge. It hasn’t run on a real Cloud account yet. Please <a href="{{ config('oxidize.repo') }}/issues">open an issue</a> with what you find.</div>
    <dl class="docs-facts">
        <div><dt>PHP application</dt><dd>Root directory <code>/</code>, domain <code>example.com</code></dd></div>
        <div><dt>Rust application</dt><dd>Root directory <code>rust</code>, domain <code>rust.example.com</code></dd></div>
        <div><dt>Database and cache</dt><dd>The same ones attached to both, in the same region</dd></div>
    </dl>
    <p><code>example.com</code> needs your own Cloudflare zone in front of it, because the Worker runs there.</p>
</x-docs.section>

<x-docs.section id="manifest" :title="$article['sections']['manifest']">
    <p>Git ignores <code>rust/oxidize.json</code>, so a Cloud build of <code>rust/</code> doesn’t have it, and every visitor would be a guest. Commit a manifest made with the Cloud settings under another name. It holds no secrets. Open <strong>Commands</strong> in the PHP environment and run:</p>
    <x-docs.code label="PHP environment · Command" :code="$manifest" />
    <p>Commit the output as <code>rust/oxidize.production.json</code>. Then add this to the PHP deploy commands, so the deployment’s output tells you when the file is out of date:</p>
    <x-docs.code label="PHP environment · Deploy command" :code="$check" />
</x-docs.section>

<x-docs.section id="rust-environment" :title="$article['sections']['rust-environment']">
    <x-docs.code label="Rust environment · Variables" :code="$environment" />
    <ul>
        <li>Cloud gives each application its own <code>APP_KEY</code>. Rust can’t read PHP’s cookies with another one.</li>
        <li>With the Rust app’s own domain in <code>APP_URL</code>, forwarded requests get a 400.</li>
        <li>You need <code>OXIDIZE_REDIS_URL</code> only with sessions, cache or queues in Redis. Cloud’s caches accept only TLS connections, which Oxidize supports since 0.7.</li>
        <li>Set the last three yourself. When you attach a database or a cache, Cloud suggests values that would put Rust’s data into the tables PHP owns.</li>
    </ul>
    <p>Turn off the deploy command <code>migrate --force</code>, which Cloud enables in the Rust application when you attach a database. PHP owns the schema. In <code>rust/Cargo.toml</code>, enable the features for what you attached, such as <code>database-mysql</code> and <code>redis</code>, on both crates.</p>
</x-docs.section>

<x-docs.section id="worker" :title="$article['sections']['worker']">
    <p>Give this Worker the route <code>example.com/*</code> in Cloudflare:</p>
    <x-docs.code label="Cloudflare Worker" :code="$worker" />
    <p>To move a route back to PHP, take its path out of the list.</p>
</x-docs.section>

<x-docs.section id="limits" :title="$article['sections']['limits']">
    <ul>
        <li>Cloud’s managed queues don’t read PHP’s <code>jobs</code> table or its Redis lists. For jobs Rust sends, add a worker to the PHP application that runs <code>php artisan queue:work database</code> (or <code>redis</code>). For messages from PHP, add one to the Rust application that runs its binary with <code>queue:work oxidize</code>.</li>
        <li>Behind the Worker, Rust sees one of Cloudflare’s addresses instead of the visitor’s, so <code>PhpThrottle</code> would count all guests together. Keep routes with guest limits in PHP. Limits by user aren’t affected.</li>
        <li><code>/build</code> on the shared domain belongs to PHP. If Rust pages load their own Vite assets, build them to another path and add it to the Worker’s list.</li>
        <li>The doctor expects both apps on one machine, so on Cloud its toolchain and manifest areas fail. Look at the session, auth, cache and proxy areas.</li>
    </ul>
    <p>The <a href="{{ $source }}/docs/laravel-cloud.md">guide on GitHub</a> has the reason for each setting.</p>
</x-docs.section>

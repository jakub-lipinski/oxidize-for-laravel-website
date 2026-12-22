@php
    $deploy = 'php artisan oxidize:deploy';
    $link = 'sudo ln -sf /srv/shop/rust/deploy/supervisor.conf /etc/supervisor/conf.d/shop-rust.conf && sudo supervisorctl update';
    $script = <<<'CODE'
        php artisan migrate --force
        php artisan oxidize:deploy
        sudo supervisorctl restart shop-rust shop-rust-worker
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="processes" :title="$article['sections']['processes']">
    <p>Production still runs two applications: your PHP app (PHP-FPM, FrankenPHP or Octane) and the Laravel Rust binary, each with its own queue worker, behind one reverse proxy. Oxidize generates the proxy rules and checks that the two agree. It doesn’t merge them into one process.</p>
    <p>On the server, after <code>composer install</code>, run:</p>
    <x-docs.code label="Shell · On the server" :code="$deploy" />
    <p>It builds the release binary with <code>cargo build --release</code> and writes three files to <code>rust/deploy/</code> with this server’s paths: <code>supervisor.conf</code>, which runs the Rust server and its worker (<code>queue:work oxidize</code>), and the same two processes as systemd units. It also sets <code>APP_ENV</code> and <code>APP_DEBUG</code> in <code>rust/.env</code> to the PHP app’s values, because a new Laravel Rust app starts with <code>APP_DEBUG=true</code>. On a new server, where <code>rust/.env</code> doesn’t exist yet, it writes the file from the PHP app’s key, database and Redis settings.</p>
    <p>The processes are named after <code>APP_NAME</code>, such as <code>shop-rust</code> and <code>shop-rust-worker</code>. <code>--name</code>, <code>--user</code> and <code>--skip-build</code> adjust them. The first time, add the files to Supervisor or systemd with the commands it prints:</p>
    <x-docs.code label="Shell · Once per server" :code="$link" />
    <p>Keep your PHP workers as they are; they run the jobs Rust sends. With Docker, run the Rust binary in its own container next to PHP. The <a href="{{ route('docs.show', 'shop-demo') }}">workshop shop</a> runs PHP-FPM, Nginx, Rust, MySQL, Redis, Mailpit and Caddy with Docker Compose. On Laravel Cloud, the two apps are <a href="{{ route('docs.show', 'laravel-cloud') }}">two Cloud applications</a>.</p>
</x-docs.section>

<x-docs.section id="deploy" :title="$article['sections']['deploy']">
    <ol>
        <li>Deploy the PHP app as usual. <code>composer install</code> runs the manifest hook, so <code>rust/oxidize.json</code> matches the release. If you build Rust separately, run <code>php artisan oxidize:manifest --path=&lt;release&gt;/rust/oxidize.json</code> there.</li>
        <li>Run <code>php artisan oxidize:deploy</code> and restart the Rust server and worker.</li>
        <li>If Rust routes changed, regenerate the proxy config and reload the proxy.</li>
        <li>Restart the Rust server and worker whenever the manifest changes. A broken manifest stops the Rust app at boot instead of serving with the wrong settings.</li>
    </ol>
    <x-docs.code label="Shell · End of a deploy script" :code="$script" />
    <p>The Composer package and the crate share version numbers. Upgrade them together; the doctor flags a mismatch.</p>
</x-docs.section>

<x-docs.section id="monitoring" :title="$article['sections']['monitoring']">
    <p><code>/oxidize/health</code>, added by the installer, answers from the Rust app. <code>/_oxidize/probe</code> without a signature answers <code>{"runtime":"rust"}</code>. Either works as a health check for the proxy or orchestrator.</p>
    <p>Watch the Rust log for Oxidize’s boot warnings: a missing manifest, deprecated <code>OXIDIZE_*</code> variables, and session store read failures. Run <a href="{{ route('docs.show', 'diagnostics') }}"><code>oxidize:doctor</code></a> against staging after each deploy.</p>
</x-docs.section>

<x-docs.section id="security" :title="$article['sections']['security']">
    <p><code>/_oxidize/probe</code> returns session details only for requests signed with the PHP <code>APP_KEY</code> in the last 60 seconds, and only about the caller’s own session. A wrong signature gets HTTP 403.</p>
    <p>Session reads are read-only by default, MACs are compared in constant time, and neither secrets nor session payloads are logged. A tampered cookie is a guest. A store outage is a guest too, or HTTP 503 with <code>OXIDIZE_SESSION_FAIL_CLOSED=true</code>. See the <a href="{{ $source }}/SECURITY.md">security review</a>.</p>
</x-docs.section>

@php
    $build = 'cd rust && cargo build --release';
    $unit = <<<'CODE'
        [Unit]
        Description=Shop (Laravel for Rust)
        After=network.target

        [Service]
        WorkingDirectory=/srv/shop/rust
        ExecStart=/srv/shop/rust/target/release/rust
        EnvironmentFile=/srv/shop/rust/.env
        Environment=SERVER_HOST=127.0.0.1 SERVER_PORT=8000
        Restart=always
        User=www-data

        [Install]
        WantedBy=multi-user.target
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="processes" :title="$article['sections']['processes']">
    <p>Production still runs two applications: your PHP app (PHP-FPM, FrankenPHP or Octane) and the Laravel for Rust binary, each with its own queue worker, behind one reverse proxy. Oxidize generates the proxy rules and checks that the two agree. It doesn’t merge them into one process.</p>
    <x-docs.code label="Shell · Build once per release" :code="$build" />
    <p>Run the binary as a service, and a second service for its worker, <code>queue:work oxidize</code>:</p>
    <x-docs.code label="systemd · rust.service" :code="$unit" />
    <p>Keep your PHP workers as they are; they run the jobs Rust sends. With Docker, run the Rust binary in its own container next to PHP. The <a href="{{ route('docs.show', 'shop-demo') }}">workshop shop</a> runs PHP-FPM, Nginx, Rust, MySQL, Redis, Mailpit and Caddy with Docker Compose.</p>
</x-docs.section>

<x-docs.section id="deploy" :title="$article['sections']['deploy']">
    <ol>
        <li>Deploy the PHP app as usual. <code>composer install</code> runs the manifest hook, so <code>rust/oxidize.json</code> matches the release. If you build Rust separately, run <code>php artisan oxidize:manifest --path=&lt;release&gt;/rust/oxidize.json</code> there.</li>
        <li>Build and start the new Rust binary with the same <code>APP_KEY</code> and <code>APP_PREVIOUS_KEYS</code> as PHP.</li>
        <li>If Rust routes changed, regenerate the proxy config and reload the proxy.</li>
        <li>Restart the Rust server and worker whenever the manifest changes. A broken manifest stops the Rust app at boot instead of serving with the wrong settings.</li>
    </ol>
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

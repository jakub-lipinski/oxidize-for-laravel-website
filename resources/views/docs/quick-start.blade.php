@php
    $commands = <<<'CODE'
        composer require jakub-lipinski/oxidize-for-laravel
        php artisan oxidize:install
        php artisan oxidize:dev
        CODE;
    $cli = <<<'CODE'
        curl -fsSL https://laravel.com/install.sh | sh
        laravel --version   # should print "Laravel CLI"
        CODE;
    $dev = <<<'CODE'
           INFO  Open http://127.0.0.1:8000

          Rust routes are served by Rust; everything else comes from PHP at http://127.0.0.1:8100.
          Press Ctrl+C to stop both apps.
        CODE;
    $health = '{"status":"ok","runtime":"rust","oxidize":"0.7.0"}';
    $whoami = '{"runtime":"rust","user":{"id":1,"name":"Ada Lovelace"},"session":"shared"}';
    $route = <<<'CODE'
        // rust/src/routes/web.rs, inside routes()
        route.get("/oxidize/health", oxidize::health);
        route.get("/oxidize/whoami", oxidize::whoami);

        route.get("/hello", async || "Hello from Rust");
        CODE;
@endphp

<x-docs.section id="requirements" :title="$article['sections']['requirements']">
    <p>You need a Laravel 11, 12 or 13 app on SQLite, MySQL, MariaDB or PostgreSQL, Rust 1.99 or later from <a href="https://rustup.rs" target="_blank" rel="noopener">rustup<span class="sr-only"> (opens in a new tab)</span></a>, Node.js, and the <a href="https://laravel.com/rust/docs/installation" target="_blank" rel="noopener">Laravel Rust CLI<span class="sr-only"> (opens in a new tab)</span></a>:</p>
    <x-docs.code label="Shell · macOS and Linux" :code="$cli" />
    <p>Laravel Herd and the Composer installer also ship a <code>laravel</code> command. If <code>laravel --version</code> prints something else, put <code>~/.laravel/bin</code> first on your <code>PATH</code>. Oxidize never installs these tools: if one is missing, the installer stops and prints the command for your operating system.</p>
</x-docs.section>

<x-docs.section id="install" :title="$article['sections']['install']">
    <p>Run these in your PHP app:</p>
    <x-docs.code label="PHP app · Shell" :code="$commands" />
    <p><code>oxidize:install</code> does the setup you would otherwise do by hand:</p>
    <ul>
        <li>Creates a Laravel Rust app in <code>./rust</code> with the official <code>laravel new --rust</code>, so it keeps the framework’s agent instructions and docs.</li>
        <li>Adds the <code>oxidize-laravel</code> crate with the feature for your database, and registers <code>OxidizeServiceProvider</code> and <code>PhpAuthServiceProvider</code>.</li>
        <li>Adds two routes, <code>/oxidize/health</code> and <code>/oxidize/whoami</code>.</li>
        <li>Points <code>rust/.env</code> at your database and <code>APP_KEY</code>, and gives Rust its own session cookie, cache and queue so it never writes into PHP’s tables.</li>
        <li>Asks to create the <code>oxidize_messages</code> and <code>oxidize_failed_jobs</code> tables, which <a href="{{ route('docs.show', 'queues') }}">messages from PHP to Rust</a> need. It runs only the package’s own migration.</li>
        <li>Writes <a href="{{ route('docs.show', 'configuration') }}">the manifest</a> of your PHP settings, builds the Rust app, and runs a quick <a href="{{ route('docs.show', 'diagnostics') }}">doctor</a> check.</li>
        <li>Adds the Oxidize <a href="{{ route('docs.show', 'coding-assistants') }}">skills for coding assistants</a> to <code>rust/.agents/skills/</code> and an Oxidize section to <code>rust/AGENTS.md</code>.</li>
    </ul>
    <p>A typical app gets one question, about the tables, asked before the build so the rest runs on its own. It asks more only when it can’t detect the answer, such as a custom encrypter or a users table it can’t find. With <code>--no-interaction</code> it skips the tables, and <code>--migrate</code> creates them without asking. Running it again changes nothing; <code>--force</code> regenerates the scaffolding.</p>
</x-docs.section>

<x-docs.section id="run" :title="$article['sections']['run']">
    <p><code>oxidize:dev</code> starts <code>php artisan serve</code>, or uses your Herd site, and <code>laravel dev</code>, then prints one URL:</p>
    <x-docs.code label="Output" :code="$dev" />
    <p>Routes defined in the Rust app are served by Rust. Every other request goes to your PHP app, so the whole site works on that URL. Logs from both apps appear together, prefixed with <code>[php]</code> and <code>[rust]</code>, and Ctrl+C stops both.</p>
</x-docs.section>

<x-docs.section id="check" :title="$article['sections']['check']">
    <p>Open <code>/oxidize/health</code> on that URL:</p>
    <x-docs.code type="json" label="GET /oxidize/health" :code="$health" />
    <p>Log in through your PHP app on the same URL, then open <code>/oxidize/whoami</code>:</p>
    <x-docs.code type="json" label="GET /oxidize/whoami" :code="$whoami" />
    <p>Rust read the PHP session and found the same user. Log out in PHP and <code>user</code> becomes <code>null</code>.</p>
</x-docs.section>

<x-docs.section id="first-route" :title="$article['sections']['first-route']">
    <p>The two routes are in <code>rust/src/routes/web.rs</code>. Add one next to them:</p>
    <x-docs.code type="rust" label="Rust · Web routes" :code="$route" />
    <p><code>laravel dev</code> rebuilds when you save. Open <code>/hello</code> on the same URL and Rust answers it. Remove the route and PHP serves <code>/hello</code> again. There is nothing to register on the PHP side.</p>
    <p>To read the session, protect routes with <code>PhpAuth</code> or accept PHP form tokens, continue with <a href="{{ route('docs.show', 'sessions-and-auth') }}">sessions and auth</a>. If something doesn’t work, run <code>php artisan oxidize:doctor</code>.</p>
</x-docs.section>

@php
    $manifest = <<<'CODE'
        php artisan oxidize:manifest
        php artisan oxidize:manifest --check   # exits with 1 when the file is stale, for CI
        CODE;
@endphp

<x-docs.section id="manifest" :title="$article['sections']['manifest']">
    <p><code>php artisan oxidize:manifest</code> writes <code>rust/oxidize.json</code> with your PHP app’s resolved settings. They come from <code>config()</code>, so cached config, config files and <code>env()</code> defaults all count. The Rust app reads the file at boot.</p>
    <p>It holds the app name and cipher, the session driver, cookie, table, connection, lifetime, encryption, domain and SameSite setting, the Redis connections and prefixes, the cache stores and prefix, the app timezone, the default auth guard and users table, how long a password confirmation lasts, Sanctum’s and <code>laravel/ai</code>’s settings when they’re installed, the queue connections, the Laravel version, and a hash of all of it.</p>
    <x-docs.code label="PHP app · Shell" :code="$manifest" />
    <p><code>oxidize:install</code> adds a Composer hook that rewrites the manifest after every <code>composer install</code>, <code>update</code> and <code>dump-autoload</code>, and <code>oxidize:dev</code> rewrites it on start. When you change a PHP setting yourself, run the command and restart the Rust app. Git ignores <code>rust/oxidize.json</code> because it holds paths for one environment, so generate it during each deploy.</p>
</x-docs.section>

<x-docs.section id="secrets" :title="$article['sections']['secrets']">
    <p>The manifest never holds a secret. The Rust app reads them from the same environment variables your PHP app uses:</p>
    <dl class="docs-facts">
        <div><dt>Encryption key</dt><dd><code>APP_KEY</code></dd></div>
        <div><dt>Previous keys</dt><dd><code>APP_PREVIOUS_KEYS</code>, during a key rotation</dd></div>
        <div><dt>Redis password</dt><dd><code>REDIS_PASSWORD</code></dd></div>
        <div><dt>Database password</dt><dd><code>DB_PASSWORD</code>, or inside the Rust app’s <code>DATABASE_URL</code></dd></div>
    </dl>
    <p>In development, the installer copies <code>APP_KEY</code> into <code>rust/.env</code>, which Git ignores. In production, give both processes the same values from your secret store.</p>
</x-docs.section>

<x-docs.section id="oxidize-settings" :title="$article['sections']['oxidize-settings']">
    <dl class="docs-facts">
        <div><dt><code>OXIDIZE_SESSION_WRITES</code></dt><dd>Lets Rust change PHP sessions with <code>put</code>, <code>forget</code> and <code>flash</code>. Off by default.</dd></div>
        <div><dt><code>OXIDIZE_AI_WRITES</code></dt><dd>Lets Rust store its turns in the <a href="{{ route('docs.show', 'ai-conversations') }}">AI conversations</a> PHP keeps. Off by default.</dd></div>
        <div><dt><code>OXIDIZE_SESSION_FAIL_CLOSED</code></dt><dd>Answers 503 when the session store is unreachable, instead of treating the visitor as a guest.</dd></div>
        <div><dt><code>OXIDIZE_LOGIN_URL</code></dt><dd>Sends browsers that <code>Authenticate</code> turns away on Rust routes to the PHP login page.</dd></div>
        <div><dt><code>OXIDIZE_CONFIRM_PASSWORD_URL</code></dt><dd>Sends browsers that <code>PhpRequirePassword</code> turns away to the PHP page that asks for the password.</dd></div>
        <div><dt><code>OXIDIZE_AUTHENTICATE_SESSION</code></dt><dd>Logs users out of Rust when their password changes, as PHP’s <code>AuthenticateSession</code> does. On by default.</dd></div>
        <div><dt><code>OXIDIZE_FRONT_DOOR</code></dt><dd>Front-door mode: unmatched requests go to the PHP app at this URL. <code>oxidize:dev</code> sets it.</dd></div>
        <div><dt><code>OXIDIZE_REDIS_HOST</code> and friends</dt><dd>Where the Rust process reaches PHP’s Redis or session files when that differs from the PHP process, for example in containers. Also <code>_PORT</code>, <code>_URL</code>, <code>_DB</code> and <code>OXIDIZE_SESSION_FILES</code>.</dd></div>
    </dl>
</x-docs.section>

<x-docs.section id="upgrading" :title="$article['sections']['upgrading']">
    <p>Oxidize 0.1 read the PHP settings from copies such as <code>OXIDIZE_SESSION_COOKIE</code>. They still work. Without a manifest, Oxidize reads them as before and logs a deprecation warning at boot. With a manifest, a copy still wins over the manifest, and the warning names it.</p>
    <p>To upgrade, run <code>php artisan oxidize:manifest</code> and <code>php artisan oxidize:doctor</code>, then delete the copies.</p>
</x-docs.section>

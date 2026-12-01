@php
    $environment = <<<'CODE'
        # PHP and Rust
        OXIDIZE_HANDSHAKE_SECRET=<the same random value in both apps>

        # Rust only
        OXIDIZE_HANDSHAKE_URL=http://127.0.0.1:8001/oxidize/handshake
        CODE;
@endphp

<x-docs.section id="handshake" :title="$article['sections']['handshake']">
    <p>In PHP, run <code>php artisan oxidize:install</code> to publish <code>config/oxidize.php</code>. Set the same random secret of at least 32 characters in both apps. The PHP route accepts a signed, short-lived challenge from a direct loopback request in <code>local</code> or <code>testing</code>.</p>
    <x-docs.code label="PHP and Rust · Local environment" :code="$environment" />
    <p>The URL assumes PHP listens on local port 8001. Update it to match your local server, and rebuild cached PHP config and routes if you changed the settings after caching.</p>
</x-docs.section>

<x-docs.section id="run-doctor" :title="$article['sections']['run-doctor']">
    <x-docs.code label="Rust app · Shell" code="laravel oxidize:doctor" />
    <p>The doctor checks the current PHP key and cipher, session store, cookie name, Redis prefixes, and queue configuration. It warns if both apps use the same migration history table. Queue checks probe read access. Verify delivery by dispatching and processing a real job in your local environment.</p>
</x-docs.section>

<x-docs.section id="common-fixes" :title="$article['sections']['common-fixes']">
    <dl class="docs-facts">
        <div><dt>Handshake failed</dt><dd>Check the direct PHP URL, matching secrets, system clocks, and PHP environment.</dd></div>
        <div><dt>Key or cipher mismatch</dt><dd>Match the current PHP key in <code>OXIDIZE_APP_KEY</code> and set <code>OXIDIZE_APP_CIPHER</code> to the PHP cipher.</dd></div>
        <div><dt>Session or cookie mismatch</dt><dd>Match the PHP session driver, connection, table or file path, and the <code>session.cookie</code> setting.</dd></div>
        <div><dt>Redis key mismatch</dt><dd>Match the connection, DB index, <code>OXIDIZE_REDIS_PREFIX</code>, and <code>OXIDIZE_CACHE_PREFIX</code> as applicable.</dd></div>
    </dl>
</x-docs.section>

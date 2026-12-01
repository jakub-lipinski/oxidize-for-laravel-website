@php($source = config('oxidize.repo').'/blob/'.config('oxidize.version'))

<x-docs.section id="architecture" :title="$article['sections']['architecture']">
    <p>Keep login, checkout, and admin in your PHP app. Send a route such as <code>/search</code> to Laravel for Rust. Oxidize lets Rust read the PHP session, look up the signed-in user, and use the same application data.</p>

    <ol class="docs-request-map" aria-label="Request flow">
        <li><span>Browser</span><strong>One domain</strong></li>
        <li><span>Reverse proxy</span><strong>Routes by path</strong></li>
        <li><span>Laravel</span><strong>PHP or Rust</strong></li>
    </ol>

    <p>PHP owns the shared schema. Oxidize reads PHP sessions by default and can pass messages between the apps over a database or Redis. Keep each runtime’s own cache, queue, and migration history configured separately.</p>
</x-docs.section>

<x-docs.section id="compatibility" :title="$article['sections']['compatibility']">
    <dl class="docs-facts">
        <div><dt>PHP app</dt><dd>Laravel 11–13, with the PHP version required by your framework</dd></div>
        <div><dt>Rust app</dt><dd>Laravel for Rust 0.1.x and Rust 1.99 or later</dd></div>
        <div><dt>Sessions</dt><dd>Database, Redis, file, and cookie. PHP and JSON serialization.</dd></div>
        <div><dt>Model import</dt><dd>MySQL/MariaDB, PostgreSQL, and SQLite</dd></div>
        <div><dt>Queue bridge</dt><dd>Database or Redis, in both directions</dd></div>
    </dl>
</x-docs.section>

<x-docs.section id="where-to-start" :title="$article['sections']['where-to-start']">
    <div class="grid gap-3 sm:grid-cols-2">
        <a href="{{ route('docs.show', 'quick-start') }}" class="docs-page-link"><span>Your apps</span>Connect PHP and Rust</a>
        <a href="{{ route('docs.show', 'shop-demo') }}" class="docs-page-link"><span>Example</span>Explore the workshop shop</a>
    </div>
    <p>See the <a href="{{ $source }}/SECURITY.md">security review</a> for session limits and the behavior of invalid cookies, store outages, and key rotation.</p>
</x-docs.section>

@php
    $generate = <<<'CODE'
        php artisan oxidize:proxy nginx   --php-upstream=unix:/run/php/php8.4-fpm.sock --rust-upstream=http://127.0.0.1:8000
        php artisan oxidize:proxy caddy   --php-upstream=fastcgi://127.0.0.1:9000
        php artisan oxidize:proxy traefik --php-upstream=http://php:8080 --rust-upstream=http://rust:8000
        CODE;
    $output = <<<'CODE'
        # Rust
        location ~ "^(?:/search/?|/search/[^/]+/?)$" {
            proxy_pass http://oxidize_rust;
            proxy_set_header Host $host;
            ...
        }

        # PHP
        location / {
            try_files $uri $uri/ /index.php?$query_string;
        }
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="generate" :title="$article['sections']['generate']">
    <p>The Rust app’s routes decide what goes to Rust. <code>oxidize:proxy</code> reads them with <code>laravel route:list --json</code> and writes the matching rules for Nginx, Caddy or Traefik:</p>
    <x-docs.code label="PHP app · Shell" :code="$generate" />
    <p>The command prints the configuration. With <code>--output=&lt;file&gt;</code> it writes the file, and when the file exists it shows a diff first. <code>--dry-run</code> shows only the diff. It never changes a server file you didn’t name.</p>
    <x-docs.code label="Nginx · Generated excerpt" :code="$output" />
    <p>To move a route, add it in Rust, regenerate, review the diff and reload the proxy. In CI, run the command with <code>--dry-run</code> against the committed file to catch a forgotten regeneration.</p>
    <p>PHP upstreams can be <code>http://host:port</code> (FrankenPHP, Octane or another web server), <code>fastcgi://host:port</code> or <code>unix:/path/to/php-fpm.sock</code> for PHP-FPM, which also needs <code>--root</code>. Traefik only proxies HTTP.</p>
    <p>The Caddy and Traefik rules close idle connections to Rust after 60 seconds. Laravel Rust closes them after 75 (<code>SERVER_IDLE_TIMEOUT</code>), and a proxy that keeps them longer, as Caddy and Traefik do by default, can send a request on a connection Rust is closing and answer 502. Nginx already closes them after 60. If you lower <code>SERVER_IDLE_TIMEOUT</code>, keep it above 60.</p>
</x-docs.section>

<x-docs.section id="route-patterns" :title="$article['sections']['route-patterns']">
    <dl class="docs-facts">
        <div><dt><code>/search</code></dt><dd><code>/search</code> and <code>/search/</code></dd></div>
        <div><dt><code>/search/{query}</code></dt><dd>One path segment in place of the parameter. <code>{post:slug}</code> works the same way.</dd></div>
        <div><dt><code>/users/user-{id}</code></dt><dd><code>user-</code> followed by one segment</dd></div>
        <div><dt><code>/archive/{year?}/{month?}</code></dt><dd><code>/archive</code>, <code>/archive/2026</code> and <code>/archive/2026/10</code></dd></div>
        <div><dt><code>/files/{*path}</code></dt><dd><code>/files/</code> followed by anything, slashes included</dd></div>
    </dl>
    <p>Proxies route by path, so a path belongs to one app whatever the method. The fallback, the front door’s catch-all route and framework routes such as <code>/broadcasting/auth</code> stay with PHP unless you pass <code>--include-framework</code>. Routes with a domain get a host rule in Caddy and Traefik, and a commented block for a separate Nginx server.</p>
</x-docs.section>

<x-docs.section id="front-door" :title="$article['sections']['front-door']">
    <p><code>oxidize:dev</code> puts the Rust app in front: it serves its own routes and streams every other request to PHP, with redirects, cookies and WebSocket upgrades passed through. That keeps development to one URL.</p>
    <p>Two things differ from a proxy. A <code>POST</code>, <code>PUT</code> or <code>DELETE</code> to <code>/</code> itself gets a 404 from Rust, because Laravel Rust fallbacks answer only <code>GET</code> and <code>HEAD</code> and the front door’s catch-all route can’t match <code>/</code>. Forms posted to any other path reach PHP. Files in the Rust app’s <code>public/</code> directory are served by PHP, and Vite serves the Rust app’s assets during development.</p>
    <div class="docs-note"><strong>Don’t use front-door mode in production.</strong> It makes the Rust process a single point of failure for the whole site and adds a hop to every PHP request. Put Nginx, Caddy or Traefik in front of both apps instead. Front-door mode only runs when <code>OXIDIZE_FRONT_DOOR</code> is set.</div>
</x-docs.section>

<x-docs.section id="public-origin" :title="$article['sections']['public-origin']">
    <p>Give both apps the same public <code>APP_URL</code>. Preserve the host, path, query string, method, and cookies at the proxy, as the generated rules do. Configure your apps to trust the proxy addresses that supply forwarded headers.</p>
    <p>Keep personalized responses out of shared caches. The demo uses <code>Cache-Control: private, no-store</code> for search results because both prices and cart counts depend on the session.</p>
    <p><strong>Laravel Cloud: verify before you rely on it.</strong> Cloud documents a domain per application and doesn’t describe splitting one domain between two Cloud apps by path. Give each app its own Cloud origin and put an edge proxy you control in front, using the generated rules with the two origins as upstreams. See the <a href="{{ $source }}/docs/level-3-production.md#laravel-cloud">deployment notes</a>.</p>
</x-docs.section>

@php
    $caddy = <<<'CODE'
        shop.example.com {
            @rust path /search /search/*
            handle @rust {
                reverse_proxy shop-rust:8000
            }

            handle {
                reverse_proxy shop-php:80
            }
        }
        CODE;
    $nginx = <<<'CODE'
        proxy_set_header Host $http_host;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_set_header X-Forwarded-For $remote_addr;

        location = /search {
            proxy_pass http://shop-rust:8000;
        }

        location ^~ /search/ {
            proxy_pass http://shop-rust:8000;
        }

        location / {
            proxy_pass http://shop-php:80;
        }
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="caddy" :title="$article['sections']['caddy']">
    <p>The matcher sends <code>/search</code> and its subpaths to Rust. The fallback handles login, cart, and all other routes in PHP. <code>handle</code> preserves the request URI.</p>
    <x-docs.code label="Caddyfile" :code="$caddy" />
</x-docs.section>

<x-docs.section id="nginx" :title="$article['sections']['nginx']">
    <p>Add these locations to the Nginx server for your public domain. Set the forwarded headers at server scope. Use your actual upstream addresses and TLS setup.</p>
    <x-docs.code label="Nginx · Server block excerpt" :code="$nginx" />
</x-docs.section>

<x-docs.section id="public-origin" :title="$article['sections']['public-origin']">
    <p>Give both apps the same public <code>APP_URL</code>. Preserve the host, path, query string, method, and cookies at the proxy. Configure your apps to trust the proxy addresses that supply forwarded headers.</p>
    <p>Keep personalized responses out of shared caches. The demo uses <code>Cache-Control: private, no-store</code> for search results because both prices and cart counts depend on the session.</p>
    <p>For Laravel Cloud, see the <a href="{{ $source }}/docs/routing.md#laravel-cloud">deployment notes</a> and verify path routing before deploying.</p>
</x-docs.section>

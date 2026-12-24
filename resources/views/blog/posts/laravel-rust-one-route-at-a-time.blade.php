@php
    $commands = <<<'CODE'
        composer require jakub-lipinski/oxidize-for-laravel
        php artisan oxidize:install
        php artisan oxidize:dev
        CODE;
@endphp

<p>Laravel Rust came out on December 1. Since then, the question I keep seeing from people with an existing app is where they would even start.</p>

<p>Most of us aren’t starting from scratch. We have a Laravel PHP app with years of migrations, a login flow that works, and queued jobs nobody wants to touch. Rewriting all of that to try a new framework doesn’t make sense, and Laravel PHP isn’t going anywhere. It still ships a release every week.</p>

<p>So I built Oxidize to start smaller. It’s an open-source package that runs your Laravel PHP app and a Laravel Rust app on the same domain, database and Redis. You move one route to Rust, say <code>/search</code>, and every other route stays in PHP.</p>

<h2>Getting started</h2>

<x-docs.code label="Shell, in your Laravel PHP app" :code="$commands" />

<p><code>oxidize:install</code> creates a Laravel Rust app inside your project and configures it from your PHP config. <code>oxidize:dev</code> starts both apps behind one URL. Rust answers the routes you write in Rust, and PHP answers everything else.</p>

<h2>Both apps know your users</h2>

<p>Someone who logs in on a PHP page is logged in on your Rust route too. Rust reads the PHP session and the remember-me cookie, and it accepts the CSRF token from your Blade forms. It can dispatch jobs to your PHP queue worker, read the same cache keys, and count requests against the same rate limits.</p>

<h2>Check before you switch</h2>

<p>You don’t have to send real traffic to Rust on day one. Add the <code>oxidize.shadow</code> middleware to a PHP route, and Oxidize sends a copy of each GET request to Rust after PHP has answered. <code>php artisan oxidize:shadow</code> lists the routes where the two answers differ.</p>

<p>Once they match, <code>oxidize:proxy</code> writes the Nginx, Caddy or Traefik rules that send that route to Rust. If something goes wrong, delete the rule. The PHP route is still there.</p>

<h2>Why I built it</h2>

<p>Laravel Rust gives teams that can’t run PHP at work a way to use Laravel. I wanted the same thing for teams that already run Laravel PHP: a way to try Laravel Rust on a route their users actually visit, without a rewrite.</p>

<p>Oxidize also ships skills for Claude Code, Codex and Grok Build, so your coding assistant knows which app owns the schema and the sessions.</p>

<p>It’s MIT licensed and isn’t an official Laravel project. Version {{ ltrim(config('oxidize.version'), 'v') }} supports Laravel Rust 0.5. If you try it, <a href="mailto:kontakt@lipinskijakub.pl">tell me</a> which route you moved first.</p>

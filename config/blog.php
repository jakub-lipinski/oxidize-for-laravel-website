<?php

/*
 * Blog posts, newest first. Each post's body is resources/views/blog/posts/{slug}.blade.php
 * and its social card is public/blog/{slug}.png, rendered from resources/og/blog/{slug}.svg.
 */

return [
    'laravel-rust-one-route-at-a-time' => [
        'title' => 'Laravel Rust, one route at a time',
        'description' => 'Laravel Rust is out. If you already run a Laravel PHP app, you can try it on one route and leave the rest of the app in PHP.',
        'published_at' => '2026-12-10',
    ],
];

<?php

it('lists blog posts at the bottom of the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeText('Laravel Rust, one route at a time')
        ->assertSee('href="/blog/laravel-rust-one-route-at-a-time"', false);
});

it('renders a blog post with its own social card', function () {
    $this->get('/blog/laravel-rust-one-route-at-a-time')
        ->assertOk()
        ->assertSee('<h1 class="display">Laravel Rust, one route at a time</h1>', false)
        ->assertSee('<meta property="og:type" content="article">', false)
        ->assertSee('/blog/laravel-rust-one-route-at-a-time.png')
        ->assertSee('php artisan oxidize:install')
        ->assertSeeText('December 10, 2026')
        ->assertSeeText('2 min read');

    expect(public_path('blog/laravel-rust-one-route-at-a-time.png'))->toBeFile();
});

it('returns 404 for an unknown post', function () {
    $this->get('/blog/missing')->assertNotFound();
});

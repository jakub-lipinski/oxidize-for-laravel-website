<?php

it('renders the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<h1 id="hero-title"', false)
        ->assertSeeText('Oxidize for Laravel.')
        ->assertSeeText('Move your Laravel app to Rust, one route at a time.')
        ->assertSee('composer require jakub-lipinski/oxidize-for-laravel')
        ->assertSee('cargo add oxidize-for-laravel');
});

it('has exactly one h1', function () {
    expect(substr_count($this->get('/')->getContent(), '<h1'))->toBe(1);
});

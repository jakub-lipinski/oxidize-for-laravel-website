<?php

it('renders the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<h1 id="hero-title"', false)
        ->assertSeeText('Oxidize for Laravel.')
        ->assertSeeText('Run Laravel on PHP and Rust side by side.')
        ->assertSee('composer require jakub-lipinski/oxidize-for-laravel')
        ->assertSee('cargo add oxidize-for-laravel');
});

it('has exactly one h1', function () {
    expect(substr_count($this->get('/')->getContent(), '<h1'))->toBe(1);
});

it('links to documentation in the same tab and shows released API examples', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeText('v0.1.0')
        ->assertSeeText('@csrf')
        ->assertDontSee('csrf_field')
        ->assertSee('PhpCsrf')
        ->assertSee('PreventRequestForgery')
        ->assertSee('oxidize_laravel::to_php')
        ->assertDontSee('Preview API')
        ->assertDontSee('Early preview')
        ->assertDontSee('v0.1 in development');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $links = (new DOMXPath($document))->query('//a[@href="/docs"]');

    expect($links->length)->toBe(1);
    expect($links->item(0)->hasAttribute('target'))->toBeFalse();
});

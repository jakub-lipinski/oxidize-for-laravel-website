<?php

it('renders the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<h1 id="hero-title"', false)
        ->assertSeeText('Oxidize for Laravel.')
        ->assertSeeText('Run Laravel on PHP and Rust side by side.')
        ->assertSee('composer require jakub-lipinski/oxidize-for-laravel')
        ->assertSee('php artisan oxidize:install')
        ->assertSee('php artisan oxidize:dev')
        ->assertDontSee('cargo add oxidize-for-laravel');
});

it('links the Laravel Daily video from the hero in a new tab', function () {
    $response = $this->get('/');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $links = (new DOMXPath($document))->query('//section[@aria-labelledby="hero-title"]//a[@href="https://www.youtube.com/watch?v=M9oJVDYPWeI"]');

    expect($links->length)->toBe(1)
        ->and($links->item(0)->getAttribute('target'))->toBe('_blank')
        ->and($links->item(0)->textContent)->toContain('Watch Povilas Korop try Oxidize on one endpoint');
});

it('lists the mentions of Oxidize in new tabs', function () {
    $response = $this->get('/');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $links = (new DOMXPath($document))->query('//section[@aria-labelledby="mentions-title"]//a');

    expect($links->length)->toBe(2)
        ->and($links->item(0)->getAttribute('href'))->toBe('https://www.youtube.com/watch?v=M9oJVDYPWeI')
        ->and($links->item(1)->getAttribute('href'))->toStartWith('https://daily.dev/posts/')
        ->and($links->item(0)->getAttribute('target'))->toBe('_blank')
        ->and($links->item(1)->getAttribute('target'))->toBe('_blank');
});

it('has exactly one h1', function () {
    expect(substr_count($this->get('/')->getContent(), '<h1'))->toBe(1);
});

it('opens documentation in the same tab and release notes in a new tab', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeText('v0.5.1')
        ->assertSeeText('Skills for coding assistants')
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
    $xpath = new DOMXPath($document);
    $links = $xpath->query('//a[@href="/docs"]');

    expect($links->length)->toBe(1);
    expect($links->item(0)->hasAttribute('target'))->toBeFalse();

    $releaseNotes = $xpath->query('//a[starts-with(normalize-space(.), "Release notes")]')->item(0);

    expect($releaseNotes->getAttribute('target'))->toBe('_blank');
    expect($releaseNotes->getAttribute('rel'))->toBe('noopener');
});

it('links to the author’s other projects in the footer', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeText('Also try')
        ->assertSee('href="https://lens.lipinskijakub.pl/"', false)
        ->assertSee('href="https://consent.lipinskijakub.pl/"', false);

    $this->get('/docs/quick-start')->assertSee('href="https://lens.lipinskijakub.pl/"', false);
});

<?php

it('renders documentation and links to the quick start', function () {
    $this->get('/docs')
        ->assertOk()
        ->assertSeeText('Introduction')
        ->assertSee('href="'.route('docs.show', 'quick-start').'"', false);

    $this->get('/docs/quick-start')
        ->assertOk()
        ->assertSeeText('Run both apps')
        ->assertSee('php artisan oxidize:install')
        ->assertSee('/oxidize/whoami');
});

it('renders the workshop walkthrough and local demo instructions', function () {
    $this->get('/docs/shop-demo')
        ->assertOk()
        ->assertSeeText('Request a quote')
        ->assertSeeText('Mailpit')
        ->assertSee('docker compose up');
});

it('ranks matches by section title and links to the matching section', function () {
    $this->getJson('/docs/search?q=csrf')
        ->assertOk()
        ->assertJsonPath('results.0.heading', 'Verify PHP CSRF tokens')
        ->assertJsonPath('results.0.url', '/docs/sessions-and-auth#csrf');

    $this->get('/docs/sessions-and-auth')
        ->assertOk()
        ->assertSee('id="csrf"', false)
        ->assertSeeText('@csrf')
        ->assertDontSee('csrf_field')
        ->assertDontSee('@@csrf');
});

it('searches terms in the article text and code', function () {
    $this->getJson('/docs/search?q=jq%20rust.json')
        ->assertOk()
        ->assertJsonCount(1, 'results')
        ->assertJsonPath('results.0.url', '/docs/shop-demo#compare-responses');
});

it('serves HTML results when JavaScript is unavailable', function () {
    $this->get('/docs/search?q=PhpAuth')
        ->assertOk()
        ->assertSee('href="/docs/sessions-and-auth#authenticate"', false);
});

it('shows an empty state and escapes an unmatched query', function () {
    $this->get('/docs/search?q='.urlencode('<b>unmatched</b>'))
        ->assertOk()
        ->assertSeeText('No results')
        ->assertDontSee('<b>unmatched</b>', false);
});

it('returns no matches for a missing or non-text query', function () {
    $this->getJson('/docs/search')->assertOk()->assertExactJson(['results' => []]);
    $this->getJson('/docs/search?q[]=redis')->assertOk()->assertExactJson(['results' => []]);
});

it('returns 404 for an unknown documentation page', function () {
    $this->get('/docs/unknown')->assertNotFound();
});

it('documents the skills for coding assistants', function () {
    $this->get('/docs/coding-assistants')
        ->assertOk()
        ->assertSeeText('oxidize-moving-routes-to-rust')
        ->assertSeeText('oxidize-troubleshooting')
        ->assertSee('php artisan boost:install')
        ->assertSee('&lt;!-- oxidize:start --&gt;', false);

    $this->get('/docs/quick-start')
        ->assertSee('href="'.route('docs.show', 'coding-assistants').'"', false);

    $this->getJson('/docs/search?q=boost')
        ->assertOk()
        ->assertJsonPath('results.0.url', '/docs/coding-assistants#boost');
});

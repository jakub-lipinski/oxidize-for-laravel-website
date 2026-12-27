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

it('documents the cache, rate limits, Sanctum tokens and shadow requests of v0.3.0', function () {
    $this->get('/docs/cache-and-rate-limits')
        ->assertOk()
        ->assertSee('PhpCache')
        ->assertSee('PhpThrottle::named');

    $this->get('/docs/shadow-requests')
        ->assertOk()
        ->assertSee('oxidize.shadow')
        ->assertSee('php artisan oxidize:shadow');

    $this->get('/docs/sessions-and-auth')
        ->assertOk()
        ->assertSee('PhpSanctumServiceProvider')
        ->assertDontSee('Oxidize doesn’t check Sanctum API tokens');

    $this->get('/docs/coding-assistants')
        ->assertOk()
        ->assertSee('oxidize-cache-and-rate-limits');
});

it('documents the Sanctum guard token of v0.6.1', function () {
    $this->get('/docs/sessions-and-auth')
        ->assertOk()
        ->assertSeeText('use what the guard authenticated the request with');
});

it('documents Laravel Rust 0.7, AI conversations and translations of v0.7.0', function () {
    $this->get('/docs/introduction')
        ->assertOk()
        ->assertSeeText('Laravel Rust 0.7.x');

    $this->get('/docs/ai-conversations')
        ->assertOk()
        ->assertSee('Inject&lt;PhpConversations&gt;', false)
        ->assertSee('OXIDIZE_AI_WRITES=true');

    $this->get('/docs/translations')
        ->assertOk()
        ->assertSee('php artisan oxidize:lang');

    $this->get('/docs/coding-assistants')
        ->assertOk()
        ->assertSee('oxidize-ai');
});

it('documents password confirmation of v0.8.0', function () {
    $this->get('/docs/sessions-and-auth')
        ->assertOk()
        ->assertSee('PhpRequirePassword::new()')
        ->assertSee('auth::tokens_table!()');

    $this->get('/docs/configuration')
        ->assertOk()
        ->assertSee('OXIDIZE_CONFIRM_PASSWORD_URL');
});

it('documents optional logins of v0.6.0', function () {
    $this->get('/docs/sessions-and-auth')
        ->assertOk()
        ->assertSee('.optional()')
        ->assertSee('Option&lt;Authenticated&lt;User&gt;&gt;', false);
});

it('documents oxidize:deploy, oxidize:import and the install tables of v0.5.1', function () {
    $this->get('/docs/deployment')
        ->assertOk()
        ->assertSee('php artisan oxidize:deploy')
        ->assertSee('supervisorctl restart shop-rust shop-rust-worker')
        ->assertDontSee('EnvironmentFile=');

    $this->get('/docs/model-import')
        ->assertOk()
        ->assertSee('php artisan oxidize:import categories products');

    $this->get('/docs/quick-start')
        ->assertOk()
        ->assertSee('--migrate');
});

it('documents Laravel Rust 0.3 support of v0.5.0', function () {
    $this->get('/docs/routing')
        ->assertOk()
        ->assertSee('SERVER_IDLE_TIMEOUT')
        ->assertSeeText('front door’s catch-all route');

    $this->get('/docs/sessions-and-auth')
        ->assertOk()
        ->assertSee('X-CSRF-Error');
});

it('documents existing PHP jobs, Horizon and cache locks of v0.4.0', function () {
    $this->get('/docs/queues')
        ->assertOk()
        ->assertSeeText('Queue existing PHP jobs and events')
        ->assertSee('oxidize:jobs')
        ->assertSeeText('See Rust’s jobs in Horizon');

    $this->get('/docs/cache-and-rate-limits')
        ->assertOk()
        ->assertSeeText('Share cache locks')
        ->assertSee('restore_lock');
});

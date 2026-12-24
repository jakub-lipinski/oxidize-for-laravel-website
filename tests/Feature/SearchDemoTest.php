<?php

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;

it('shows both Laravel search forms and the current setup steps', function () {
    $this->get('/demo')
        ->assertOk()
        ->assertSeeText('Laravel PHP')
        ->assertSeeText('Laravel Rust')
        ->assertSee('/php-logo.svg')
        ->assertSee('/rust-logo.svg')
        ->assertSee('action="/demo/search/php"', false)
        ->assertSee('action="/demo/search/rust"', false)
        ->assertSeeInOrder(['Live response', 'Throughput', '1,046.7', 'p95 latency', '10.78'])
        ->assertSeeInOrder(['Live response', 'Throughput', '6,626.1', 'p95 latency', '1.80'])
        ->assertDontSeeText('Results returned')
        ->assertSeeText('Higher is better')
        ->assertSeeText('Lower is better')
        ->assertSeeInOrder([
            'composer require jakub-lipinski/oxidize-for-laravel',
            'php artisan oxidize:install',
            'php artisan oxidize:dev',
            '/oxidize/health',
            '/oxidize/whoami',
            'php artisan oxidize:proxy caddy',
        ])
        ->assertDontSee('oxidize-for-laravel:^0.1.0')
        ->assertDontSee('cargo add oxidize-laravel@0.1.0')
        ->assertDontSee('#configure-the-bridge');

    $this->get('/')
        ->assertOk()
        ->assertSee('href="/demo"', false)
        ->assertDontSee('/demo#benchmark')
        ->assertSeeText('6.3×');
});

it('calls the selected runtime, forwards the search query, and reports a measured response time', function (string $runtime, string $endpoint) {
    $origin = config('oxidize.demo_origin');
    $products = [['name' => 'Drill bit 0001', 'net_cents' => 1137]];

    Http::preventStrayRequests();
    Http::fake(["{$origin}{$endpoint}*" => Http::response(['products' => $products])]);

    $response = $this->getJson("/demo/search/{$runtime}?q=Drill%20bit")
        ->assertOk()
        ->assertJsonPath('products', $products)
        ->assertHeaderContains('Cache-Control', 'no-store');

    expect($response->json('response_ms'))->toBeGreaterThanOrEqual(0)
        ->and($response->json('answers'))->toBeInt()->toBeGreaterThan(1)
        ->and($response->json('slowest_ms'))->toBeGreaterThanOrEqual(0);

    Http::assertSent(fn (Request $request) => $request->method() === 'GET'
        && str_starts_with($request->url(), "{$origin}{$endpoint}?")
        && $request['q'] === 'Drill bit');
})->with([
    ['php', '/catalog/api'],
    ['rust', '/search/api'],
]);

it('counts the answers that arrived before the search backend went away', function () {
    Http::fake(['*' => Http::sequence()
        ->push(['products' => []])
        ->push(['products' => []])
        ->push(['products' => []])
        ->pushFailedConnection()]);

    $this->getJson('/demo/search/rust?q=Bolt')
        ->assertOk()
        ->assertJsonPath('answers', 2);
});

it('has no slowest answer when the search backend goes away after the first one', function () {
    Http::fake(['*' => Http::sequence()->push(['products' => []])->pushFailedConnection()]);

    $this->getJson('/demo/search/rust?q=Bolt')
        ->assertOk()
        ->assertJsonPath('answers', 0)
        ->assertJsonPath('slowest_ms', null);
});

it('rejects unknown runtimes or invalid queries without calling the demo origin', function () {
    Http::fake();

    $this->getJson('/demo/search/unknown?q=Bolt')->assertNotFound();
    $this->getJson('/demo/search/php?q[]=Bolt')->assertUnprocessable();
    $this->getJson('/demo/search/rust?q='.str_repeat('a', 101))->assertUnprocessable();

    Http::assertNothingSent();
});

it('returns a retryable error when the search backend is unavailable', function () {
    Http::fake(['*' => Http::failedConnection()]);

    $this->getJson('/demo/search/rust?q=Bolt')
        ->assertServiceUnavailable()
        ->assertJsonPath('message', 'The search backend is unavailable. Try again in a moment.');
});

it('rejects non-search responses from the demo origin', function () {
    Http::fake(['*' => Http::response(['message' => 'Internal backend error'], 500)]);

    $this->getJson('/demo/search/php?q=Bolt')
        ->assertServiceUnavailable()
        ->assertJsonMissing(['message' => 'Internal backend error']);
});

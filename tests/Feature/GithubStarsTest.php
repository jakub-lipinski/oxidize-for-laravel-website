<?php

use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    // Replace the default GitHub stub from TestCase so each test sets its own answer.
    $http = new Factory;
    $http->preventStrayRequests();
    Http::swap($http);

    $this->withoutDefer();
});

function githubLink(string $html): DOMElement
{
    $document = new DOMDocument;
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);

    return (new DOMXPath($document))
        ->query('//nav[@aria-label="Main"]//a[@href="'.config('oxidize.repo').'"]')
        ->item(0);
}

function visibleText(DOMElement $element): string
{
    $clone = $element->cloneNode(true);
    $xpath = new DOMXPath($element->ownerDocument);

    foreach (iterator_to_array($xpath->query('.//*[contains(@class, "sr-only")]', $clone)) as $hidden) {
        $hidden->parentNode->removeChild($hidden);
    }

    return trim(preg_replace('/\s+/', ' ', $clone->textContent));
}

it('shows the star count next to GitHub in the menu', function () {
    Http::fake(['api.github.com/repos/*' => Http::response(['stargazers_count' => 107])]);

    $link = githubLink($this->get('/')->assertOk()->getContent());

    expect(visibleText($link))->toBe('GitHub 107')
        ->and(trim(preg_replace('/\s+/', ' ', $link->textContent)))->toBe('GitHub 107 stars (opens in a new tab)')
        ->and($link->getAttribute('target'))->toBe('_blank');
});

it('asks the GitHub API for this repository', function () {
    Http::fake(['api.github.com/repos/*' => Http::response(['stargazers_count' => 107])]);

    $this->get('/')->assertOk();

    Http::assertSent(fn (Request $request) => $request->method() === 'GET'
        && $request->url() === 'https://api.github.com/repos/jakub-lipinski/oxidize-for-laravel'
        && $request->hasHeader('User-Agent', 'oxidize-for-laravel-website'));
});

it('shows the count on documentation pages too', function () {
    Http::fake(['api.github.com/repos/*' => Http::response(['stargazers_count' => 107])]);

    expect(visibleText(githubLink($this->get('/docs/quick-start')->assertOk()->getContent())))->toBe('GitHub 107');
});

it('asks GitHub once and serves the cached count afterwards', function () {
    Http::fake(['api.github.com/repos/*' => Http::response(['stargazers_count' => 107])]);

    $this->get('/')->assertOk();
    $this->get('/docs/quick-start')->assertOk();
    $this->get('/')->assertOk();

    Http::assertSentCount(1);
});

it('formats the count', function (int $stars, string $visible, string $spoken) {
    Http::fake(['api.github.com/repos/*' => Http::response(['stargazers_count' => $stars])]);

    $link = githubLink($this->get('/')->getContent());

    expect(visibleText($link))->toBe("GitHub {$visible}")
        ->and($link->textContent)->toContain("{$visible} {$spoken}");
})->with([
    'none' => [0, '0', 'stars'],
    'one' => [1, '1', 'star'],
    'under a thousand' => [999, '999', 'stars'],
    'a thousand' => [1000, '1k', 'stars'],
    'thousands' => [1250, '1.3k', 'stars'],
    'tens of thousands' => [12000, '12k', 'stars'],
]);

it('shows only GitHub when the API fails and nothing is cached', function (Closure $response) {
    Http::fake(['api.github.com/repos/*' => $response]);

    $link = githubLink($this->get('/')->assertOk()->getContent());

    expect(visibleText($link))->toBe('GitHub')
        ->and($link->textContent)->not->toContain('star');
})->with([
    'server error' => [fn () => Http::response(['message' => 'Server Error'], 500)],
    'rate limited' => [fn () => Http::response(['message' => 'API rate limit exceeded'], 403)],
    'no count in the body' => [fn () => Http::response(['message' => 'Not Found'], 200)],
    'count is not a number' => [fn () => Http::response(['stargazers_count' => '107'])],
    'connection failure' => [fn () => Http::failedConnection()],
]);

it('does not ask again within the hour after a failure', function () {
    Http::fake(['api.github.com/repos/*' => Http::failedConnection()]);

    $this->get('/')->assertOk();
    $this->get('/')->assertOk();

    Http::assertSentCount(1);
});

it('refreshes a stale count after an hour', function () {
    Http::fake(['api.github.com/repos/*' => Http::sequence()
        ->push(['stargazers_count' => 107])
        ->push(['stargazers_count' => 120])]);

    $this->get('/')->assertOk();
    $this->travel(61)->minutes();

    // The stale count is served while the refresh runs after the response.
    expect(visibleText(githubLink($this->get('/')->getContent())))->toBe('GitHub 107')
        ->and(Cache::get('github-stars'))->toBe(120)
        ->and(visibleText(githubLink($this->get('/')->getContent())))->toBe('GitHub 120');
});

it('keeps the last count when a refresh fails', function () {
    Http::fake(['api.github.com/repos/*' => Http::sequence()
        ->push(['stargazers_count' => 107])
        ->pushFailedConnection()]);

    $this->get('/')->assertOk();
    $this->travel(61)->minutes();
    $this->get('/')->assertOk();

    expect(Cache::get('github-stars'))->toBe(107)
        ->and(visibleText(githubLink($this->get('/')->getContent())))->toBe('GitHub 107');
});

<?php

it('renders the landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<h1 id="hero-title"', false)
        ->assertSeeText('Oxidize for Laravel')
        ->assertSeeText('Run Laravel on PHP and Rust side by side')
        ->assertSee('composer require jakub-lipinski/oxidize-for-laravel')
        ->assertSee('php artisan oxidize:install')
        ->assertSee('php artisan oxidize:dev')
        ->assertDontSee('cargo add oxidize-for-laravel');
});

it('opens the film from the hero in the player', function () {
    $response = $this->get('/');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);

    expect($xpath->query('//section[@aria-labelledby="hero-title"]//button[@data-film="/films/route"]')->length)->toBe(1)
        ->and($xpath->query('//dialog[@id="player"]//video[not(@src)]')->length)->toBe(1);
});

it('links the Laravel Daily video and the release notes from the hero', function () {
    $document = new DOMDocument;
    $document->loadHTML($this->get('/')->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $links = (new DOMXPath($document))->query('//section[@aria-labelledby="hero-title"]//ul//a');

    expect($links->length)->toBe(2)
        ->and($links->item(0)->getAttribute('href'))->toBe('https://www.youtube.com/watch?v=M9oJVDYPWeI')
        ->and($links->item(1)->getAttribute('href'))->toEndWith('/releases/tag/'.config('oxidize.version'));
});

it('shows the code of both runtimes right after the hero', function () {
    $this->get('/')->assertSeeInOrder(['id="hero-title"', 'id="code-title"', 'id="how-title"', 'id="speed-title"'], false);
});

it('lists the mentions of Oxidize in new tabs', function () {
    $response = $this->get('/');

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $links = (new DOMXPath($document))->query('//section[@aria-labelledby="mentions-title"]//a');

    expect($links->length)->toBe(3)
        ->and($links->item(0)->getAttribute('href'))->toBe('https://www.youtube.com/watch?v=M9oJVDYPWeI')
        ->and($links->item(1)->getAttribute('href'))->toStartWith('https://laravel-news.com/community/')
        ->and($links->item(2)->getAttribute('href'))->toStartWith('https://daily.dev/posts/');

    foreach ($links as $link) {
        expect($link->getAttribute('target'))->toBe('_blank');
    }
});

it('has exactly one h1', function () {
    expect(substr_count($this->get('/')->getContent(), '<h1'))->toBe(1);
});

it('opens documentation in the same tab and release notes in a new tab', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSeeText('v0.7.0')
        ->assertSeeText('Skills for coding assistants')
        ->assertSeeTextInOrder(['Claude Code', 'Codex', 'Grok Build', 'Antigravity', 'OpenCode', 'T3 Code'])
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

it('loads each film only when a visitor plays it', function () {
    $response = $this->get('/')
        ->assertSee('preload="none"', false);

    foreach (['chat', 'shadow', 'route'] as $film) {
        $response->assertSee("data-film=\"/films/{$film}\"", false)->assertDontSee("/films/{$film}.mp4", false);
        expect(public_path("films/{$film}.mp4"))->toBeFile()
            ->and(public_path("films/{$film}.webp"))->toBeFile();
    }
});

it('offers the three setup commands to copy in the hero', function () {
    $hero = Str::between($this->get('/')->assertOk()->getContent(), 'aria-labelledby="hero-title"', '</section>');

    expect($hero)->toContain(
        'data-copy="composer require jakub-lipinski/oxidize-for-laravel"',
        'data-copy="php artisan oxidize:install"',
        'data-copy="php artisan oxidize:dev"',
    );
});

it('draws one dot for each of the 2,000 chats', function () {
    $page = $this->get('/')->assertOk()
        ->assertSeeInOrder(['data-chat-from="php"', 'data-chat-from="rust"'], false)
        ->assertSeeInOrder(['Laravel PHP', '800', 'Laravel Rust', '2,000'])
        ->getContent();

    // Each row holds 80 dots. Every picture has them twice, unlit and lit.
    expect(substr_count(Str::betweenFirst($page, '<path d="M.5 0.5', '"'), 'h79.01'))->toBe(25)
        ->and($page)->toContain('--open: 60%', '--open: 0%');
});

it('lists every docs page in the small-screen menu', function () {
    $menu = Str::between($this->get('/')->assertOk()->getContent(), '<dialog id="menu"', '</dialog>');

    foreach (array_merge(...array_values(config('documentation'))) as $slug => $article) {
        expect($menu)->toContain('href="'.route('docs.show', $slug, absolute: false).'"', e($article['title']));
    }
});

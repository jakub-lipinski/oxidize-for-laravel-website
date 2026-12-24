@php
    $command = <<<'CODE'
        php artisan oxidize:lang            # every language in lang/
        php artisan oxidize:lang pl de
        php artisan oxidize:lang --check    # exits with 1 when a file is missing or stale, for CI
        CODE;
    $example = <<<'CODE'
        // PHP: __('messages.welcome', ['name' => $user->name])
        // lang/en/messages.php: 'welcome' => 'Welcome back, :name!'
        lang::get!("Welcome back, :name!", name = user.name)
        CODE;
    $middleware = <<<'CODE'
        use laravel::http::{Next, Request, Response, middleware};
        use laravel::lang;
        use oxidize_laravel::PhpSession;

        #[middleware]
        pub async fn php_locale(mut request: Request, next: Next) -> laravel::Result<Response> {
            let session = PhpSession::of(&mut request).await?;
            if let Some(locale) = session.get::<String>("locale")? {
                lang::set_locale(locale);
            }

            Ok(next.run(request).await)
        }
        CODE;
@endphp

<x-docs.section id="copy" :title="$article['sections']['copy']">
    <p>Laravel Rust reads <code>lang/{locale}.json</code>, with the English text as the key and plural forms of its own. <code>oxidize:lang</code> writes those files from your PHP app’s translations:</p>
    <x-docs.code label="PHP app · Shell" :code="$command" />
    <p>Lines that only the Rust file has stay. Restart the Rust app afterwards, as it reads the files at boot.</p>
</x-docs.section>

<x-docs.section id="keys" :title="$article['sections']['keys']">
    <p>A line from <code>lang/pl.json</code> keeps its key. A line from a file such as <code>lang/pl/messages.php</code> gets the English line with the same key instead:</p>
    <x-docs.code type="rust" label="Rust · The same line" :code="$example" />
    <p>Laravel’s validation messages come along the same way. The command lists what it couldn’t convert, such as a line without an English counterpart.</p>
    <p><code>trans_choice()</code> lines such as <code>:count file|:count files</code> become Laravel Rust’s plural forms, checked against what PHP shows for each count. This part needs PHP’s <code>intl</code> extension.</p>
</x-docs.section>

<x-docs.section id="locale" :title="$article['sections']['locale']">
    <p>When PHP keeps the visitor’s language in the session, read it in a middleware:</p>
    <x-docs.code type="rust" label="Rust · Middleware" :code="$middleware" />
</x-docs.section>

@php
    $read = <<<'CODE'
        use laravel::prelude::*;
        use oxidize_laravel::PhpSession;

        pub async fn cart(session: PhpSession) -> laravel::Result<impl IntoResponse> {
            let items = session
                .get::<serde_json::Value>("cart.items")
                .map_err(|error| laravel::Error::msg(error.to_string()))?;
            Ok(Json(items))
        }
        CODE;
    $auth = <<<'CODE'
        use laravel::auth::Authenticate;
        use oxidize_laravel::PhpAuth;

        // Inside your web route registration:
        route
            .get("/account", account::show)
            .middleware(Authenticate::via::<PhpAuth<User>>());
        CODE;
    $csrfDirective = '@'.'csrf';
    $form = <<<CODE
        <form method="POST" action="/search/42/quote">
            {$csrfDirective}
            <button type="submit">Ask for a quote</button>
        </form>
        CODE;
    $csrf = <<<'CODE'
        use laravel::http::middleware::PreventRequestForgery;
        use oxidize_laravel::PhpCsrf;

        route
            .post("/search/{id}/quote", search::quote)
            .without_middleware::<PreventRequestForgery>()
            .middleware(PhpCsrf)
            .middleware(Authenticate::via::<PhpAuth<User>>());
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="read-sessions" :title="$article['sections']['read-sessions']">
    <p>Use the <code>PhpSession</code> extractor in a Rust handler. <code>get</code> supports dot notation and returns <code>None</code> for a missing key. The <code>cart.items</code> key below belongs to the workshop shop. Use the keys your PHP app stores.</p>
    <x-docs.code label="Rust · Session handler" :code="$read" />
    <p>Sessions are read-only by default. To update an existing session, set <code>OXIDIZE_SESSION_WRITES=true</code>. Concurrent PHP and Rust writes to the same session can race. Review the <a href="{{ $source }}/crates/oxidize-laravel/src/session/mod.rs">session configuration reference</a> before enabling writes.</p>
</x-docs.section>

<x-docs.section id="authenticate" :title="$article['sections']['authenticate']">
    <p>After registering <code>PhpAuthServiceProvider&lt;User&gt;</code>, add the guard to routes that require a PHP user. The handler can then take <code>Authenticated&lt;User&gt;</code>. The workshop search instead resolves the guard from the container so guests can browse too.</p>
    <x-docs.code label="Rust · Protected route" :code="$auth" />
    <p><code>PhpAuth</code> reads the PHP login and remember-me cookies and checks the session password fingerprint when present. Set <code>OXIDIZE_LOGIN_URL</code> to send unauthenticated browsers to the PHP sign-in page. API clients requesting JSON receive HTTP 401.</p>
</x-docs.section>

<x-docs.section id="csrf" :title="$article['sections']['csrf']">
    <p>Render <code>&#64;csrf</code> in a PHP Blade form. On that Rust route, replace the native <code>PreventRequestForgery</code> middleware with <code>PhpCsrf</code>, which verifies the token against the PHP session.</p>
    <x-docs.code label="PHP · Blade form" :code="$form" />
    <x-docs.code label="Rust · Quote route excerpt" :code="$csrf" />
    <p>A missing or mismatched token returns HTTP 419. Keep the auth guard on routes that require a signed-in user.</p>
</x-docs.section>

<x-docs.section id="sanctum" :title="$article['sections']['sanctum']">
    <p>Sanctum’s SPA authentication uses the PHP session, so <code>PhpAuth</code> sees users who logged in through it. Sanctum’s stateful domains and guard are in <a href="{{ route('docs.show', 'configuration') }}">the manifest</a>.</p>
    <p>Oxidize doesn’t check Sanctum API tokens from <code>personal_access_tokens</code>. Keep token-authenticated endpoints in PHP, or verify the token table yourself in Rust.</p>
</x-docs.section>

<x-docs.section id="failure-and-rotation" :title="$article['sections']['failure-and-rotation']">
    <p>A tampered session cookie is handled as a guest. When the PHP session store is unreachable, Oxidize logs a warning and defaults to guest mode. Set <code>OXIDIZE_SESSION_FAIL_CLOSED=true</code> to return HTTP 503 on a store read failure.</p>
    <p>Keep the current key and previous keys in sync during rotation. Give the Rust process the same <code>APP_PREVIOUS_KEYS</code> as PHP. Some users may have to sign in again after rotating the current key. See the <a href="{{ $source }}/SECURITY.md">security review</a>.</p>
</x-docs.section>

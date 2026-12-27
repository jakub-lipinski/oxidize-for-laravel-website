@php
    $sanctum = <<<'CODE'
        // src/app.rs
        providers.add(oxidize_laravel::PhpSanctumServiceProvider::<User>::new());

        // src/routes/api.rs
        use oxidize_laravel::{PhpAbilities, PhpAccessToken, PhpSanctum};

        route.middleware(Authenticate::via::<PhpSanctum<User>>()).group(|route| {
            route.get("/orders", orders::index).middleware(PhpAbilities::all(["orders:read"]));
            route.post("/orders", orders::store);
        });

        pub async fn store(Authenticated(user): Authenticated<User>, token: PhpAccessToken) -> laravel::Result<Json<Value>> {
            laravel::abort_unless(token.can("orders:create"), 403)?;
            // ...
        }
        CODE;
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
    $optional = <<<'CODE'
        route
            .get("/", home::show)
            .middleware(Authenticate::via::<PhpAuth<User>>().optional());

        pub async fn show(user: Option<Authenticated<User>>) -> String {
            match user {
                Some(Authenticated(user)) => format!("Hello, {}", user.name),
                None => "Hello, guest".to_owned(),
            }
        }
        CODE;
    $confirm = <<<'CODE'
        use oxidize_laravel::PhpRequirePassword;

        route
            .get("/billing", billing::show)
            .middleware(Authenticate::via::<PhpAuth<User>>())
            .middleware(PhpRequirePassword::new());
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
    <x-docs.code type="rust" label="Rust · Session handler" :code="$read" />
    <p>Sessions are read-only by default. To update an existing session, set <code>OXIDIZE_SESSION_WRITES=true</code>. Concurrent PHP and Rust writes to the same session can race. Review the <a href="{{ $source }}/crates/oxidize-laravel/src/session/mod.rs" target="_blank" rel="noopener">session configuration reference<span class="sr-only"> (opens in a new tab)</span></a> before enabling writes.</p>
</x-docs.section>

<x-docs.section id="authenticate" :title="$article['sections']['authenticate']">
    <p>After registering <code>PhpAuthServiceProvider&lt;User&gt;</code>, add the guard to routes that require a PHP user. The handler can then take <code>Authenticated&lt;User&gt;</code>.</p>
    <x-docs.code type="rust" label="Rust · Protected route" :code="$auth" />
    <p><code>PhpAuth</code> reads the PHP login and remember-me cookies and checks the session password fingerprint when present. Set <code>OXIDIZE_LOGIN_URL</code> to send unauthenticated browsers to the PHP sign-in page. API clients requesting JSON receive HTTP 401.</p>
    <p>For a page guests can open too, chain <code>.optional()</code> and take <code>Option&lt;Authenticated&lt;User&gt;&gt;</code>. Guests get <code>None</code>, also with <code>OXIDIZE_LOGIN_URL</code> set. <code>.or::&lt;G&gt;()</code> tries another guard for the same user type when there is no PHP login.</p>
    <x-docs.code type="rust" label="Rust · Optional login" :code="$optional" />
</x-docs.section>

<x-docs.section id="confirm-password" :title="$article['sections']['confirm-password']">
    <p><code>PhpRequirePassword</code> is PHP’s <code>password.confirm</code> middleware. It lets a request through when the user confirmed their password in the PHP app within <code>auth.password_timeout</code>. Add it after <code>PhpAuth</code>:</p>
    <x-docs.code type="rust" label="Rust · Confirmed password" :code="$confirm" />
    <p>Set <code>OXIDIZE_CONFIRM_PASSWORD_URL</code> to the PHP page that asks for the password, <code>/user/confirm-password</code> with Fortify, to send browsers there. JSON requests get PHP’s 423, and so does everyone without that setting. <code>.timeout(Duration::from_secs(900))</code> sets another limit for one route.</p>
    <p>Two-factor login stays in PHP. With Fortify, a user who has entered only their password isn’t logged in yet, so Rust sees a guest until PHP accepts the code.</p>
</x-docs.section>

<x-docs.section id="csrf" :title="$article['sections']['csrf']">
    <p>Render <code>&#64;csrf</code> in a PHP Blade form. On that Rust route, replace the native <code>PreventRequestForgery</code> middleware with <code>PhpCsrf</code>, which verifies the token against the PHP session.</p>
    <x-docs.code type="php" label="PHP · Blade form" :code="$form" />
    <x-docs.code type="rust" label="Rust · Quote route excerpt" :code="$csrf" />
    <p>A missing or mismatched token returns HTTP 419, as in PHP. A route that still runs Laravel Rust’s own <code>PreventRequestForgery</code> answers 403 with <code>X-CSRF-Error: token-mismatch</code> instead. Keep the auth guard on routes that require a signed-in user.</p>
</x-docs.section>

<x-docs.section id="sanctum" :title="$article['sections']['sanctum']">
    <p>Sanctum’s SPA authentication uses the PHP session, so <code>PhpAuth</code> sees users who logged in through it. For API tokens, register <code>PhpSanctumServiceProvider</code> and protect routes with <code>PhpSanctum</code>. Tokens your PHP app issued with <code>createToken()</code> then work on Rust routes.</p>
    <x-docs.code type="rust" label="Rust · Token routes" :code="$sanctum" />
    <p><code>PhpSanctum</code> follows Sanctum’s guard: a user logged in to the PHP session through <code>sanctum.guard</code> comes first and may do everything, then the bearer token is looked up in <code>personal_access_tokens</code>. A token must belong to your user model, be inside <code>sanctum.expiration</code> and before its own <code>expires_at</code>. <code>PhpAbilities::all</code> and <code>PhpAbilities::any</code> are Sanctum’s <code>abilities</code> and <code>ability</code> middleware, with the same 403. Both they and <code>PhpAccessToken</code> use what the guard authenticated the request with, so a logged-in user whose request also carries a bearer token gets the transient token, as in PHP.</p>
    <p>Rust leaves <code>last_used_at</code> alone unless you set <code>OXIDIZE_SANCTUM_LAST_USED=true</code>. Issue and revoke tokens in PHP. Callbacks set with <code>Sanctum::authenticateAccessTokensUsing()</code> and custom token models don’t apply to Rust routes.</p>
    <p>Laravel Rust has API tokens of its own. Their table is also named <code>personal_access_tokens</code>, with other columns, so leave <code>auth.tokens()</code> and <code>auth::tokens_table!()</code> out of the Rust app. <a href="{{ route('docs.show', 'diagnostics') }}"><code>php artisan oxidize:doctor</code></a> reports a clash.</p>
</x-docs.section>

<x-docs.section id="failure-and-rotation" :title="$article['sections']['failure-and-rotation']">
    <p>A tampered session cookie is handled as a guest. When the PHP session store is unreachable, Oxidize logs a warning and defaults to guest mode. Set <code>OXIDIZE_SESSION_FAIL_CLOSED=true</code> to return HTTP 503 on a store read failure.</p>
    <p>Keep the current key and previous keys in sync during rotation. Give the Rust process the same <code>APP_PREVIOUS_KEYS</code> as PHP. Some users may have to sign in again after rotating the current key. See the <a href="{{ $source }}/SECURITY.md" target="_blank" rel="noopener">security review<span class="sr-only"> (opens in a new tab)</span></a>.</p>
</x-docs.section>

@php
    $repo = config('oxidize.repo');
    $version = config('oxidize.version');
    $composer = implode("\n", [
        'composer config repositories.oxidize vcs \\',
        "  {$repo}.git",
        'composer require jakub-lipinski/oxidize-for-laravel:'.ltrim($version, 'v'),
        'php artisan oxidize:install',
    ]);
    $cargo = <<<TOML
        [dependencies.oxidize-laravel]
        git = "{$repo}.git"
        tag = "{$version}"
        features = ["database-mysql"]
        TOML;
    $providers = <<<'CODE'
        use oxidize_laravel::{OxidizeServiceProvider, PhpAuthServiceProvider};

        // Inside Application::configure() in the Rust app:
        .with_providers(|providers| {
            providers.add(OxidizeServiceProvider);
            providers.add(PhpAuthServiceProvider::<User>::new());
        })
        CODE;
    $handler = <<<'CODE'
        use laravel::prelude::*;
        use serde_json::{Value, json};

        use crate::models::User;

        pub async fn show(Authenticated(user): Authenticated<User>) -> Json<Value> {
            Json(json!({ "id": user.id, "name": user.name }))
        }
        CODE;
    $route = <<<'CODE'
        use laravel::auth::Authenticate;
        use oxidize_laravel::PhpAuth;

        // Inside your web route registration:
        route
            .get("/account/identity", identity::show)
            .middleware(Authenticate::via::<PhpAuth<User>>());
        CODE;
    $environment = <<<'CODE'
        APP_URL=https://shop.example.com
        SESSION_COOKIE=shop_rust_session

        OXIDIZE_APP_KEY=<your PHP APP_KEY>
        OXIDIZE_APP_NAME=<your PHP APP_NAME>
        OXIDIZE_SESSION_COOKIE=<your PHP session.cookie>
        OXIDIZE_SESSION_DRIVER=database
        OXIDIZE_SESSION_TABLE=sessions
        CODE;
@endphp

<x-docs.section id="add-to-your-apps" :title="$article['sections']['add-to-your-apps']">
    <p>Start with your PHP Laravel app and a <a href="https://laravel.com/rust/docs/installation">Laravel for Rust app</a>. This guide uses a shared MySQL database and pins both Oxidize packages to the GitHub release.</p>
    <h3>In the PHP app</h3>
    <x-docs.code label="PHP · Shell" :code="$composer" />
    <h3>In the Rust app</h3>
    <p>Add this dependency table to <code>Cargo.toml</code>. Use <code>database-postgres</code> or <code>database-sqlite</code> if your app uses that driver.</p>
    <x-docs.code label="Rust · Cargo.toml" :code="$cargo" />
    <p>Register the providers in the application builder. Import your app’s <code>User</code> model, mapped to the PHP users table and derived as <code>Authenticatable</code>. You can <a href="{{ route('docs.show', 'model-import') }}">generate the model</a> after registering <code>OxidizeServiceProvider</code>.</p>
    <x-docs.code label="Rust · Application builder excerpt" :code="$providers" />
</x-docs.section>

<x-docs.section id="configure-the-bridge" :title="$article['sections']['configure-the-bridge']">
    <p>Point the Rust database connection at the PHP database. Set both apps’ public <code>APP_URL</code> to the same origin. On Rust, replace the placeholders below with values from PHP and give Rust’s own session a distinct cookie name.</p>
    <x-docs.code label="Rust · .env example" :code="$environment" />
    <p>Match PHP’s actual session driver, table or Redis settings, lifetime, and encryption. With Redis, also match the Redis database and prefixes. For a PHP cipher other than AES-256-CBC, set <code>OXIDIZE_APP_CIPHER</code> to match.</p>
    <div class="docs-note"><strong>Keep PHP in charge of the shared schema.</strong> Run Rust migrations against a separate database or schema. See <a href="{{ route('docs.show', 'model-import') }}#migrations">migration history</a>.</div>
</x-docs.section>

<x-docs.section id="serve-a-route" :title="$article['sections']['serve-a-route']">
    <p>Add a Rust handler called <code>identity::show</code> and register it in your web routes. This example returns the identity of the user signed in through PHP.</p>
    <x-docs.code label="Rust · Identity handler" :code="$handler" />
    <x-docs.code label="Rust · Web route excerpt" :code="$route" />
    <p><a href="{{ route('docs.show', 'routing') }}">Configure your reverse proxy</a> to send <code>/account/identity</code> to Rust and leave login in PHP. Sign in through PHP and visit the new path under the same domain. You should see your own user ID and name.</p>
    <p>If the request fails, run <a href="{{ route('docs.show', 'diagnostics') }}"><code>oxidize:doctor</code></a> in a local environment to check the session settings.</p>
    <p>For a complete example, <a href="{{ route('docs.show', 'shop-demo') }}">follow a request through the workshop shop</a>.</p>
</x-docs.section>

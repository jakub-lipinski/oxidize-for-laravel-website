@php
    $generate = <<<'CODE'
        php artisan oxidize:import categories products
        CODE;
    $check = <<<'CODE'
        php artisan oxidize:import categories products --check
        CODE;
    $source = config('oxidize.repo').'/blob/'.config('oxidize.version');
@endphp

<x-docs.section id="generate" :title="$article['sections']['generate']">
    <p>Register <code>OxidizeServiceProvider</code>, configure the shared database connection, and run <code>oxidize:import</code> in the PHP app. It runs the Rust app’s <code>laravel oxidize:import</code> in <code>rust/</code>, which you can also call there directly. Run PHP’s migrations first so the importer can read the tables.</p>
    <x-docs.code label="PHP app · Shell" :code="$generate" />
    <p>Oxidize writes <code>src/models/category.rs</code> and <code>src/models/product.rs</code>. Declare the generated modules and any modules they reference in <code>src/models/mod.rs</code>. Use <code>--connection=name</code> to choose a different configured connection or <code>--all</code> to inspect all tables.</p>
    <p>Generated models map SQL names and nullable columns, and include supported <code>belongs_to</code> relationships. The importer skips tables without a supported single-column primary key. Primary keys and the foreign keys that point to them are <code>u64</code> on every database, like the ID of the <code>User</code> in a new Laravel Rust app. Fortify’s two-factor secret and recovery codes stay out of the user model’s JSON. See the <a href="{{ $source }}/examples/shop-rust/src/models/product.rs" target="_blank" rel="noopener">shop’s generated product model<span class="sr-only"> (opens in a new tab)</span></a>.</p>
</x-docs.section>

<x-docs.section id="schema-drift" :title="$article['sections']['schema-drift']">
    <p>Run the same import command with <code>--check</code> after applying PHP migrations in CI. The command exits with status 1 when generated models differ or are missing. It leaves files untouched.</p>
    <x-docs.code label="PHP app · CI check" :code="$check" />
    <p>When the change is intentional, re-run the import with <code>--force</code> and review the diff before committing it. Without it, Oxidize writes the missing models and leaves the ones that differ. <code>--all</code> also keeps models you wrote yourself.</p>
    <p>The import runs inside the Rust app, so the app has to compile first.</p>
</x-docs.section>

<x-docs.section id="migrations" :title="$article['sections']['migrations']">
    <div class="docs-note"><strong>PHP owns the shared schema.</strong> Run Laravel Rust migrations against a separate database or PostgreSQL schema.</div>
    <p>Laravel Rust 0.1.2 uses a fixed history table named <code>migrations</code>. If both apps use the same schema, PHP’s migration records can conceal pending Rust migrations with matching filenames. Select a separate Rust connection with <code>laravel migrate --database=&lt;connection&gt;</code>.</p>
</x-docs.section>

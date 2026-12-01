@php
    $title = 'Oxidize for Laravel | Run Laravel on PHP and Rust side by side';
    $description = 'Serve selected routes with Laravel for Rust alongside your PHP Laravel app. Both apps share a domain, database and user sessions.';
@endphp

<x-site :title="$title" :description="$description" :canonical="rtrim(config('app.url'), '/').'/'">
    <main id="main" tabindex="-1">
        <x-landing.hero />
        <x-landing.code />
        <x-landing.how-it-works />
        <x-landing.features />
        <x-landing.formats />
        <x-landing.cta />
    </main>
</x-site>

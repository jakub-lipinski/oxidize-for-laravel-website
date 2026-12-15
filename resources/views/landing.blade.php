@php
    $title = 'Oxidize for Laravel | Run Laravel on PHP and Rust side by side';
    $description = 'Serve selected routes with Laravel Rust alongside your Laravel PHP app. Both apps share a domain, database and user sessions.';
@endphp

<x-site :title="$title" :description="$description" :canonical="rtrim(config('app.url'), '/').'/'">
    <main id="main" tabindex="-1">
        <x-landing.hero />
        <x-landing.how-it-works />
        <x-landing.code />
        <x-landing.formats />
        <x-landing.features />
        <x-landing.mentions />
        <x-landing.posts />
        <x-landing.cta />
    </main>
</x-site>

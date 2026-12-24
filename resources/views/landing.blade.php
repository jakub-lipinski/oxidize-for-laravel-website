@php
    $title = 'Oxidize for Laravel | Run Laravel on PHP and Rust side by side';
    $description = 'Serve selected routes with Laravel Rust alongside your Laravel PHP app. Both apps share a domain, database and user sessions.';
@endphp

<x-site :title="$title" :description="$description" :canonical="rtrim(config('app.url'), '/').'/'">
    <main id="main" tabindex="-1">
        <x-landing.hero />

        <div class="day" data-ground="day">
            <div class="wrap zone">
                <x-landing.code />
                <x-landing.routes />
                <x-landing.speed />
            </div>
        </div>

        <x-landing.chat />

        <div class="day" data-ground="day">
            <div class="wrap zone">
                <x-landing.shadow />
                <x-landing.commands />
                <x-landing.mentions />
                <x-landing.posts />
                <x-landing.sponsor />
            </div>
        </div>

        <x-landing.cta />
        <x-landing.player />
    </main>
</x-site>

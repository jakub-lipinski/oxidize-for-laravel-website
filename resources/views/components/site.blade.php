@props([
    'title',
    'description',
    'canonical',
    'documentation' => false,
    'type' => 'website',
    'image' => '/og.png?v=0.7.0',
    'imageAlt' => 'Oxidize for Laravel. Run Laravel on PHP and Rust side by side.',
])

@php($ogImage = rtrim(config('app.url'), '/').$image)

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="theme-color" content="#FBFAF7">
    <meta name="color-scheme" content="light">

    <meta property="og:type" content="{{ $type }}">
    <meta property="og:site_name" content="Oxidize for Laravel">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $imageAlt }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <link rel="icon" href="/favicon.ico" sizes="16x16 32x32 48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#main" class="sr-only z-50 rounded-[3px] bg-ink px-4 py-2 text-sm text-paper focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Skip to content</a>

    <x-landing.top-strip />

    <div class="px-3 sm:px-6">
        <div class="mx-auto max-w-[1200px] border-x border-hairline">
            <x-landing.nav :documentation="$documentation" />

            {{ $slot }}

            <x-landing.footer />
        </div>
    </div>
</body>
</html>

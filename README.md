# Oxidize for Laravel: website

Landing page for [Oxidize for Laravel](https://github.com/jakub-lipinski/oxidize-for-laravel), the bridge that lets a Laravel PHP app and a Laravel for Rust app run side by side.

Laravel 13, Blade, Tailwind CSS v4 and a little vanilla JS. Fonts (Geist, Geist Mono) are self-hosted.

## Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
composer dev
```

## Scripts

| Command | What it does |
|---|---|
| `composer dev` | Runs the app, queue, logs and Vite together |
| `npm run build` | Production build of CSS and JS |
| `npm run assets` | Renders the favicon set, app icons, brand PNGs and `public/og.png` from their SVG masters |
| `./vendor/bin/pest` | Runs the tests |

## Where things live

- `resources/views/landing.blade.php`: the page, composed of components in `resources/views/components/landing/`
- `resources/views/components/art/`: the logo mark and the interactive isometric illustration
- `resources/brand/`: logo masters and usage notes
- `resources/og/og.svg`: source of the social card

Not an official Laravel project.

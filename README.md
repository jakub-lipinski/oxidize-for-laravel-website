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

## Live search demo

`/demo` queries the PHP and Rust JSON APIs from the Oxidize shop at tag `v0.1.0`. Set `OXIDIZE_DEMO_ORIGIN` to the shop’s Caddy origin if it differs from the default, `http://127.0.0.1:18093`.

For local development, start the regular shop with Docker Compose and set `OXIDIZE_DEMO_ORIGIN=http://127.0.0.1:8080`. For the public demo, run only the `caddy` service and its dependencies with the website’s Compose override. From the website checkout, point the paths below at your release checkout:

```sh
SHOP_PORT=18093 OXIDIZE_DEMO_CADDYFILE="$PWD/scripts/demo.Caddyfile" \
  docker compose -p oxidize-public-search \
  -f ../oxidize-laravel/examples/docker-compose.yml \
  -f scripts/demo.compose.yml up -d --build --wait caddy
```

The override keeps Caddy on loopback and serves only the two read-only search endpoints. The website reports live round-trip times to those endpoints. The load-test figures come from the tagged shop’s benchmark runs.

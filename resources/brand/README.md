# Oxidize for Laravel: logo

The mark is an isometric block whose right face has oxidized: one part of the app already runs on Rust.
It shares its construction with the Lens and Consent marks (64 px tile, 16 px corner radius, white line drawing).

## Files

| File | Use |
|---|---|
| `oxidize-mark.svg` | Primary mark (rounded tile). Favicon, avatars, docs, anywhere the logo stands alone. |
| `oxidize-mark-square.svg` | Full-bleed tile for platforms that round corners themselves (Apple touch icon, maskable PWA icon). |
| `oxidize-lockup.svg` | Mark + "Oxidize for Laravel" on light backgrounds. Text is outlined (Geist SemiBold / Medium). |
| `oxidize-lockup-dark.svg` | Same lockup for dark backgrounds. |
| `oxidize-glyph-ink.svg`, `oxidize-glyph-white.svg` | Block without the tile, for one-colour use (print, embossing, monochrome UI). |
| `png/` | Raster exports of the mark (64 to 1024 px) and lockups (1200 px wide). |

Rebuild every PNG, the favicon set and the OG image with `npm run assets`.

## Colours

| Name | HEX | RGB |
|---|---|---|
| Oxide (tile) | `#B5431A` | 181 67 26 |
| White (glyph) | `#FFFFFF` | 255 255 255 |
| Ink (name) | `#0E0E10` | 14 14 16 |
| Grey ("for Laravel") | `#6F6B64` | 111 107 100 |

White on oxide has a contrast ratio of 5.6:1.

## Rules

- Clear space around the mark: at least a quarter of its width (the tile's corner radius).
- Minimum size: 16 px for the mark, 120 px wide for the lockup.
- In the lockup, the name is Geist SemiBold and "for Laravel" is Geist Medium in grey. The gap between mark and text is a quarter of the mark's height.
- Do not recolour the tile, rotate the block, add shadows or gradients, or place the tile on busy photos.
- The mark is stroke-based like its siblings; keep it as an SVG master rather than redrawing it.

Not an official Laravel project. Trademark clearance has not been checked.

## Demo runtime logos

- [PHP logo](https://www.php.net/download-logos.php) by Colin Viebrock, [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/). The original SVG is stored as `public/php-logo.svg`.
- [Rust language logo](https://rust-lang.org/logos/rust-logo-blk.svg) by the Rust Foundation, [CC BY 4.0](https://creativecommons.org/licenses/by/4.0/). The original SVG is stored as `public/rust-logo.svg`.

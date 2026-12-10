// Renders every raster asset from its SVG master.
// Masters: resources/brand/*.svg (logo) and resources/og/og.svg (social card).
// Usage: npm run assets
import { Resvg } from '@resvg/resvg-js';
import { copyFileSync, mkdirSync, readdirSync, readFileSync, writeFileSync } from 'node:fs';

const fontDir = 'node_modules/geist/dist/fonts';
const fontFiles = [
    `${fontDir}/geist-sans/Geist-Medium.ttf`,
    `${fontDir}/geist-sans/Geist-SemiBold.ttf`,
    `${fontDir}/geist-mono/GeistMono-Regular.ttf`,
    `${fontDir}/geist-mono/GeistMono-Medium.ttf`,
];

const render = (file, width) =>
    new Resvg(readFileSync(file, 'utf8'), {
        fitTo: { mode: 'width', value: width },
        font: { fontFiles, loadSystemFonts: false, defaultFontFamily: 'Geist' },
    })
        .render()
        .asPng();

const brand = 'resources/brand';
const written = [];
const write = (path, data) => {
    writeFileSync(path, data);
    written.push(path);
};

// Website icons
copyFileSync(`${brand}/oxidize-mark.svg`, 'public/favicon.svg');
write('public/apple-touch-icon.png', render(`${brand}/oxidize-mark-square.svg`, 180));
write('public/icon-192.png', render(`${brand}/oxidize-mark.svg`, 192));
write('public/icon-512.png', render(`${brand}/oxidize-mark.svg`, 512));
write('public/icon-maskable-512.png', render(`${brand}/oxidize-mark-square.svg`, 512));

// favicon.ico with 16, 32 and 48 px PNG frames
const frames = [16, 32, 48].map((size) => ({ size, png: render(`${brand}/oxidize-mark.svg`, size) }));
const header = Buffer.alloc(6 + 16 * frames.length);
header.writeUInt16LE(0, 0);
header.writeUInt16LE(1, 2);
header.writeUInt16LE(frames.length, 4);
let offset = header.length;
frames.forEach(({ size, png }, i) => {
    const entry = 6 + 16 * i;
    header.writeUInt8(size, entry);
    header.writeUInt8(size, entry + 1);
    header.writeUInt16LE(1, entry + 4);
    header.writeUInt16LE(32, entry + 6);
    header.writeUInt32LE(png.length, entry + 8);
    header.writeUInt32LE(offset, entry + 12);
    offset += png.length;
});
write('public/favicon.ico', Buffer.concat([header, ...frames.map((f) => f.png)]));

// Brand PNG exports (README, social profiles, slides)
mkdirSync(`${brand}/png`, { recursive: true });
for (const size of [64, 128, 256, 512, 1024]) write(`${brand}/png/oxidize-mark-${size}.png`, render(`${brand}/oxidize-mark.svg`, size));
write(`${brand}/png/oxidize-lockup-1200.png`, render(`${brand}/oxidize-lockup.svg`, 1200));
write(`${brand}/png/oxidize-lockup-dark-1200.png`, render(`${brand}/oxidize-lockup-dark.svg`, 1200));

// Social card
write('public/og.png', render('resources/og/og.svg', 1200));

// Blog post cards: resources/og/blog/{slug}.svg -> public/blog/{slug}.png
mkdirSync('public/blog', { recursive: true });
for (const file of readdirSync('resources/og/blog').filter((name) => name.endsWith('.svg'))) {
    write(`public/blog/${file.replace(/\.svg$/, '.png')}`, render(`resources/og/blog/${file}`, 1200));
}

console.log(`Rendered ${written.length} files:\n  ${written.join('\n  ')}`);

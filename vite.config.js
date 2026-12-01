import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Self-hosted Geist (no third-party font CDN).
            fonts: [
                local('Geist', {
                    variants: [{ src: 'node_modules/geist/dist/fonts/geist-sans/Geist-Variable.woff2', weight: '100 900' }],
                }),
                local('Geist Mono', {
                    variants: [{ src: 'node_modules/geist/dist/fonts/geist-mono/GeistMono-Variable.woff2', weight: '100 900' }],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});

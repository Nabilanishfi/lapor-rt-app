import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import { defineConfig, lazyPlugins } from 'vite-plus';

export default defineConfig({
    plugins: lazyPlugins(() => [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Fonts are downloaded at build time and served locally, so the demo works offline.
            fonts: [bunny('Plus Jakarta Sans', { weights: [400, 500, 600, 700, 800] })],
        }),
        tailwindcss(),
    ]),
    server: {
        cors: true,
        watch: { ignored: ['**/storage/framework/views/**', '**/vendor/**'] },
    },
});

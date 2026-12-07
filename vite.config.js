import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";
import vue from '@vitejs/plugin-vue';
import { fileURLToPath, URL } from 'node:url';
import islands from './vendor/aaix/laravel-islands/vite.js';
import islandsDatagrid from './vendor/aaix/laravel-islands-datagrid/vite.js';
import islandsSearch from './vendor/aaix/laravel-islands-search/vite.js';
import islandsGallery from './vendor/aaix/laravel-islands-gallery/vite.js';
import watchBuild from './resources/js/vite/watch-build.js';

export default defineConfig(() => {
    return {
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/panel.js'],
                refresh: true,
            }),
            tailwindcss(),
            vue(),
            islands({ path: 'app/Pages', theme: { output: false } }),
            islandsDatagrid(),
            islandsSearch(),
            islandsGallery(),
            watchBuild({
                stylesheets: ['resources/css/app.css'],
                sourceDirectories: ['resources/views', 'resources/js/shell', 'app/Pages', 'app/Modules'],
            }),
        ],
        build: {
            rolldownOptions: {
                experimental: {
                    incrementalBuild: true,
                },
            },
        },
        resolve: {
            alias: {
                '@shell': fileURLToPath(
                    new URL('./resources/js/shell', import.meta.url),
                ),
                '@shared': fileURLToPath(
                    new URL('./app/Pages/@Shared', import.meta.url),
                ),
            },
        },
        server: {
            host: '0.0.0.0',
            port: 5178,
            origin: 'http://localhost:5178',
            cors: {
                origin: /^http:\/\/(localhost|127\.0\.0\.1)(:\d+)?$/,
            },
            hmr: {
                host: 'localhost',
            },
            watch: {
                ignored: ['**/vendor/**', '**/storage/**'],
            },
        },
    };
});

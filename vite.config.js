import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            // CSS Tailwind + skrip halaman publik; hasilnya di public/build (ber-hash & terminify).
            input: ['resources/css/app.css', 'public/js/app.js'],
            refresh: true,
        }),
    ],
});

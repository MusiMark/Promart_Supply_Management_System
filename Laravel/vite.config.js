import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // CSS
                'resources/css/app.css', 
                'resources/css/main.css',
                'resources/css/nav.css',

                // JS
                'resources/js/app.js',
                'resources/js/main.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});

import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/welcome_page.js', 'resources/css/slider.css','resources/js/slider.js',],
            refresh: true,
        }),
    ],
});

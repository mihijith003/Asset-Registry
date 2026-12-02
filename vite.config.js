import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/vendor.css', // Bootstrap 5 + Bootstrap Icons (app layout only)
                'resources/css/app.css',
                'resources/css/layout.css', // design tokens, shell, print (app layout only)
                'resources/js/app.js',
                'resources/js/labels.js', // QR label sheet only (assets/labels.blade.php)
                'resources/js/dashboard.js', // dashboard charts only (dashboard.blade.php)
            ],
            refresh: true,
        }),
    ],
});

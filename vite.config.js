import { defineConfig } from 'vite';
import laravel, { refreshPaths }  from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament_plugins.css',
                // 'resources/css/filament/admin/theme.css',
                // 'public/vendor/nuxtifyts/dash-stack-theme/resources/css/theme.css',
                'vendor/nuxtifyts/dash-stack-theme/resources/css/theme.css',
                // 'resources/js/filament-chart-js-plugins.js',

            ],
            refresh: [
                ...refreshPaths,
                'app/Livewire/**',
            ],
        }),
    ],
});

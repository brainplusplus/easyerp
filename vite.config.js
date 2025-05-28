import { defineConfig } from 'vite';
import laravel, { refreshPaths }  from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/filament_plugins.css',
                // 'resources/css/filament/admin/theme.css',
                'vendor/nuxtifyts/dash-stack-theme/resources/css/theme.css',
                // 'resources/js/filament-chart-js-plugins.js',
                'resources/css/custom.css',
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: [
                ...refreshPaths,
                'app/Livewire/**',
            ],
        }),
    ],
});

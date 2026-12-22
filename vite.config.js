import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Jetstream application (Tailwind CSS v4)
                'resources/css/app.css',
                'resources/js/app.js',
                // Public website (hand-written CSS, no Tailwind)
                'resources/css/site.css',
                'resources/js/site.js',
                // QR digital menu (/qr-menu): standalone, display only
                'resources/css/qr-menu.css',
                'resources/js/qr-menu.js',
                // Role dashboards (Tailwind CSS v4, Alpine via Livewire, ApexCharts)
                'resources/css/dashboard.css',
                'resources/js/dashboard.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    // MapLibre (café locator) starts its web worker as an ES module.
    worker: { format: 'es' },
});
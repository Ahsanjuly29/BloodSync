import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { VitePWA } from 'vite-plugin-pwa';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/pwa-handler.js'
            ],
            refresh: true,
        }),
        VitePWA({
            registerType: 'autoUpdate',
            injectRegister: 'auto',
            outDir: 'public/build',
            buildBase: '/build/',
            workbox: {
                globPatterns: ['**/*.{js,css,html,png,jpg,svg,ico}'],
                runtimeCaching: [
                    {
                        urlPattern: /^https:\/\/fonts\.googleapis\.com\/.*/i,
                        handler: 'CacheFirst',
                        options: {
                            cacheName: 'google-fonts-cache',
                            expiration: {
                                maxEntries: 10,
                                maxAgeSeconds: 60 * 60 * 24 * 365
                            }
                        }
                    }
                ]
            },
            manifest: {
                name: 'ঐক্য ব্লাড ইউনিট',
                short_name: 'রক্ত২৪',
                description: 'রক্তদাতা এবং গ্রহীতার মধ্যে দ্রুত সংযোগকারী প্ল্যাটফর্ম',
                theme_color: '#FF0000',
                background_color: '#8B0000',
                display: 'standalone',
                icons: [
                    {
                        src: '/assets/images/icons/icon-192x192.png',
                        sizes: '192x192',
                        type: 'image/png'
                    },
                    {
                        src: '/assets/images/icons/icon-512x512.png',
                        sizes: '512x512',
                        type: 'image/png'
                    }
                ]
            }
        })
    ],
});

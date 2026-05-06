const CACHE_NAME = 'rokto24-cache-v1';
const OFFLINE_URL = '/offline';

const urlsToCache = [
    '/',
    OFFLINE_URL,
    '/js/performance.js',
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
        .then(cache => {
            // Use try-catch or map to individual fetch requests to not fail whole cache on 1 404
            return Promise.allSettled(urlsToCache.map(url => cache.add(url)));
        })
        .catch(err => console.error('Cache install error', err))
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

self.addEventListener('fetch', event => {
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(() => {
                return caches.match(OFFLINE_URL);
            })
        );
    } else {
        event.respondWith(
            caches.match(event.request).then(response => {
                return response || fetch(event.request);
            })
        );
    }
});

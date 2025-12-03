const CACHE_NAME = "ssp-v1";
const CACHE_NAME = "ssp-v2";
const urlsToCache = [
    "/",
    "/css/app.css",
    "/js/app.js",
    "https://cdn.tailwindcss.com",
    "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css",
    "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/webfonts/fa-solid-900.woff2",
    "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/webfonts/fa-brands-400.woff2",
    "https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap",
    "https://fonts.gstatic.com/s/poppins/v20/pxiEyp8kv8JHgFVrJJfecg.woff2",
];

const CACHE_NAME_OLD = "ssp-v1";

// Install event
self.addEventListener("install", function (event) {
    event.waitUntil(
        caches.open(CACHE_NAME).then(function (cache) {
            return cache.addAll(urlsToCache);
        })
    );
});

// Fetch event with CSS priority
self.addEventListener("fetch", function (event) {
    // Prioritize CSS files
    if (
        event.request.destination === "style" ||
        event.request.url.includes(".css") ||
        event.request.url.includes("font-awesome") ||
        event.request.url.includes("fonts.googleapis.com") ||
        event.request.url.includes("tailwindcss")
    ) {
        event.respondWith(
            caches.open(CACHE_NAME).then(function (cache) {
                return cache.match(event.request).then(function (response) {
                    if (response) {
                        return response;
                    }
                    return fetch(event.request)
                        .then(function (response) {
                            if (response.status === 200) {
                                cache.put(event.request, response.clone());
                            }
                            return response;
                        })
                        .catch(function () {
                            // Return cached version if network fails
                            return cache.match(event.request);
                        });
                });
            })
        );
        return;
    }

    // Handle other requests
    event.respondWith(
        caches.match(event.request).then(function (response) {
            if (response) {
                return response;
            }
            return fetch(event.request).then(function (response) {
                if (response.status === 200 && event.request.method === "GET") {
                    const responseClone = response.clone();
                    caches.open(CACHE_NAME).then(function (cache) {
                        cache.put(event.request, responseClone);
                    });
                }
                return response;
            });
        })
    );
});

// Activate event
self.addEventListener("activate", function (event) {
    event.waitUntil(
        caches.keys().then(function (cacheNames) {
            return Promise.all(
                cacheNames.map(function (cacheName) {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

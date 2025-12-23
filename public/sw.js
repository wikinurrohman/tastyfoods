const CACHE_NAME = "foodtasty-v3";

/**
 * =========================
 * HALAMAN & FILE PUBLIK
 * =========================
 */
const STATIC_PAGES = [
    "/",
    "/home",
    "/berita",
    "/galeri",
    "/tentang",
    "/kontak",
    "/offline.html",
];

const STATIC_ASSETS = [
    "/css/app.css",
    "/js/app.js",
    "/manifest.json",
    "/icon-192.png",
    "/icon-512.png",
];

/**
 * =========================
 * INSTALL
 * =========================
 */
self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll([...STATIC_PAGES, ...STATIC_ASSETS]);
        })
    );
    self.skipWaiting();
});

/**
 * =========================
 * ACTIVATE
 * =========================
 */
self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => key !== CACHE_NAME)
                        .map((key) => caches.delete(key))
                )
            )
    );
    self.clients.claim();
});

/**
 * =========================
 * FETCH
 * =========================
 */
self.addEventListener("fetch", (event) => {
    const request = event.request;

    // 🚫 JANGAN cache dashboard (auth)
    if (request.url.includes("/dashboard")) {
        return;
    }

    // 🖼️ CACHE GAMBAR (INI KUNCI FOTO OFFLINE)
    if (request.destination === "image") {
        event.respondWith(
            caches.open(CACHE_NAME).then((cache) =>
                cache.match(request).then((cached) => {
                    return (
                        cached ||
                        fetch(request)
                            .then((res) => {
                                cache.put(request, res.clone());
                                return res;
                            })
                            .catch(() => cache.match("/offline.png"))
                    );
                })
            )
        );
        return;
    }

    // 📄 HALAMAN & FILE
    event.respondWith(
        fetch(request)
            .then((res) => {
                const clone = res.clone();
                caches.open(CACHE_NAME).then((cache) => {
                    cache.put(request, clone);
                });
                return res;
            })
            .catch(() => {
                return caches.match(request).then((res) => {
                    return res || caches.match("/offline.html");
                });
            })
    );
});

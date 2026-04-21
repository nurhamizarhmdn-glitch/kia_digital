const CACHE_NAME = "kia-digital-v1";
const assets = [
  "/KIA/",
  "/KIA/index.php",
  "/KIA/admin.php",
  "/KIA/koneksi.php",
  "/KIA/manifest.json",
  "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
];

// Install
self.addEventListener("install", evt => {
  evt.waitUntil(
    caches.open(CACHE_NAME).then(cache => {
      console.log("PWA: Mengunduh aset...");
      return cache.addAll(assets);
    })
  );
});

// Fetch
self.addEventListener("fetch", evt => {
  evt.respondWith(
    caches.match(evt.request).then(cacheRes => {
      return cacheRes || fetch(evt.request);
    })
  );
});

// Activate (Hapus cache lama)
self.addEventListener("activate", evt => {
  evt.waitUntil(
    caches.keys().then(keys => {
      return Promise.all(keys
        .filter(key => key !== CACHE_NAME)
        .map(key => caches.delete(key))
      );
    })
  );
});
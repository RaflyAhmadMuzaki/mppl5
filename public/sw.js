/**
 * SIMPEL — Service Worker (Online-Only dengan Fallback Offline)
 * Scope: /
 * Kebijakan Caching:
 *  - TIDAK ADA precache aset app (CSS, JS, gambar, font, API, halaman /admin, data laporan).
 *  - SATU-SATUNYA yang disimpan: /offline.html di cache khusus 'simpel-offline-v1'.
 *  - Navigasi (HTML): Network-First, jika jaringan gagal baru tampilkan /offline.html.
 *  - Seluruh request lainnya: Lewat langsung ke network tanpa respondWith.
 */

const OFFLINE_CACHE = 'simpel-offline-v2';

// Install: Cache hanya /offline.html dan langsung aktifkan
self.addEventListener('install', (event) => {
  self.skipWaiting();
  event.waitUntil(
    caches.open(OFFLINE_CACHE).then((cache) => {
      return cache.add('/offline.html');
    })
  );
});

// Activate: Hapus SEMUA cache versi lama dan segera klaim client
self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => {
      return Promise.all(
        keys.map((key) => {
          if (key !== OFFLINE_CACHE) {
            console.log('[PWA SW] Menghapus cache lama:', key);
            return caches.delete(key);
          }
        })
      );
    }).then(() => self.clients.claim())
  );
});

// Fetch: Hanya intervensi mode navigasi (request halaman HTML)
self.addEventListener('fetch', (event) => {
  if (event.request.mode === 'navigate') {
    event.respondWith(
      fetch(event.request).catch(() => {
        return caches.match('/offline.html');
      })
    );
  }
  // Request non-navigasi (CSS, JS, Gambar, API, POST, dll) dibiarkan langsung lewat ke network
});

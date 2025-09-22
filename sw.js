self.addEventListener("install", (event) => {
  event.waitUntil(
    caches.open("abuczziebot-cache").then((cache) => {
      return cache.addAll([
        "index.html",
        "chatbot.php",
        "manifest.json",
        "style.css"
      ]);
    })
  );
});

self.addEventListener("fetch", (event) => {
  event.respondWith(
    caches.match(event.request).then((response) => {
      return response || fetch(event.request);
    })
  );
});

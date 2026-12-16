/*
 * Satu Service Worker untuk:
 * - Firebase Cloud Messaging (background notification)
 * - Web Push fallback (event push)
 * - Cache aset statis
 *
 * File ini menggantikan registrasi terpisah firebase-messaging-sw.js.
 */

importScripts(
    "https://www.gstatic.com/firebasejs/10.14.1/firebase-app-compat.js"
);
importScripts(
    "https://www.gstatic.com/firebasejs/10.14.1/firebase-messaging-compat.js"
);

firebase.initializeApp({
    apiKey: "AIzaSyAGvBgOnO6SrsMWO0DWMVVAn2CgQ8P0QiU",
    authDomain: "faceid-b6868.firebaseapp.com",
    projectId: "faceid-b6868",
    storageBucket: "faceid-b6868.firebasestorage.app",
    messagingSenderId: "962803674925",
    appId: "1:962803674925:web:a7530c6501a8976c80ada4",
    measurementId: "G-1DXECD3053",
});

const messaging = firebase.messaging();
const CACHE = "app-static-v3";
const STATIC_EXT = /\.(?:css|js|png|jpg|jpeg|svg|webp|woff2?|ico)$/i;

self.addEventListener("install", (event) => {
    event.waitUntil(self.skipWaiting());
});

self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches
            .keys()
            .then((keys) =>
                Promise.all(
                    keys
                        .filter((key) => key !== CACHE)
                        .map((key) => caches.delete(key))
                )
            )
            .then(() => self.clients.claim())
    );
});

// Firebase messages received while the page is in the background/closed.
messaging.onBackgroundMessage((payload) => {
    const title = payload.notification?.title || payload.data?.title || "SIAFI";
    const options = {
        body:
            payload.notification?.body ||
            payload.data?.body ||
            "Anda memiliki notifikasi baru.",
        icon:
            payload.notification?.icon ||
            payload.data?.icon ||
            "/icons/icon-192x192.png",
        data: {
            url: payload.data?.url || "/guru/dashboard",
        },
    };

    return self.registration.showNotification(title, options);
});

// Web Push fallback sent by Minishlink/WebPush.
// Ignore FCM-shaped payloads here because Firebase handles those above.
self.addEventListener("push", (event) => {
    let payload = {};

    try {
        payload = event.data ? event.data.json() : {};
    } catch {
        payload = { body: event.data?.text() || "" };
    }

    if (payload.from || payload.fcmOptions || payload.messageType) {
        return;
    }

    const title =
        payload.title || payload.notification?.title || "SIAFI";

    const options = {
        body:
            payload.body ||
            payload.notification?.body ||
            "Anda memiliki notifikasi baru.",
        icon: payload.icon || "/icons/icon-192x192.png",
        data: {
            url: payload.url || payload.data?.url || "/guru/dashboard",
        },
    };

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener("notificationclick", (event) => {
    event.notification.close();

    let target;

    try {
        target = new URL(
            event.notification.data?.url || "/guru/dashboard",
            self.location.origin
        );
    } catch {
        target = new URL("/guru/dashboard", self.location.origin);
    }

    // Never navigate a notification click to another origin.
    if (target.origin !== self.location.origin) {
        target = new URL("/guru/dashboard", self.location.origin);
    }

    event.waitUntil(
        self.clients
            .matchAll({ type: "window", includeUncontrolled: true })
            .then((clientList) => {
                for (const client of clientList) {
                    if (
                        client.url.startsWith(self.location.origin) &&
                        "focus" in client
                    ) {
                        if ("navigate" in client) {
                            client.navigate(target.href);
                        }
                        return client.focus();
                    }
                }

                return self.clients.openWindow(target.href);
            })
    );
});

// Network-first cache hanya untuk aset statis same-origin.
self.addEventListener("fetch", (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== "GET") return;
    if (url.origin !== self.location.origin) return;
    if (request.mode === "navigate") return;
    if (
        url.pathname.startsWith("/guru/") ||
        url.pathname.startsWith("/api/")
    ) {
        return;
    }
    if (url.pathname.startsWith("/models/")) return;
    if (!STATIC_EXT.test(url.pathname)) return;

    event.respondWith(
        fetch(request)
            .then((response) => {
                if (response && response.ok) {
                    const copy = response.clone();
                    caches
                        .open(CACHE)
                        .then((cache) => cache.put(request, copy))
                        .catch(() => {});
                }

                return response;
            })
            .catch(async () => {
                const cached = await caches.match(request);
                return cached || Response.error();
            })
    );
});

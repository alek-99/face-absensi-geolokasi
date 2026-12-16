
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
    measurementId: "G-1DXECD3053"
});

const messaging = firebase.messaging();

messaging.onBackgroundMessage((payload) => {
    const title = payload.notification?.title || "SIAFI";

    const options = {
        body: payload.notification?.body || "Anda memiliki notifikasi baru.",
        icon: "/icons/icon-192x192.png",
        data: {
            url: payload.data?.url || "/guru/dashboard"
        }
    };

    self.registration.showNotification(title, options);
});

self.addEventListener("notificationclick", (event) => {
    event.notification.close();

    const targetUrl = event.notification.data?.url || "/guru/dashboard";

    event.waitUntil(
        clients.matchAll({
            type: "window",
            includeUncontrolled: true
        }).then((clientList) => {
            for (const client of clientList) {
                if ("focus" in client) {
                    client.navigate(targetUrl);
                    return client.focus();
                }
            }

            return clients.openWindow(targetUrl);
        })
    );
});

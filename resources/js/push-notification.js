
import { getToken } from "firebase/messaging";
import { getFirebaseMessaging } from "./firebase";

/*
|--------------------------------------------------------------------------
| KONFIGURASI PUSH NOTIFICATION SIAFI
|--------------------------------------------------------------------------
*/

const VAPID_KEY =
    "BE_F5kmV5eXrsTM4QbbC6Z7uBa17FV1wXU8C0IwkQpxLeJOgijZoSWRuBSaYBGeq5WTEQyvK8TwP0Pdn6R6UuCwY";

const REGISTER_URL = "/guru/save-push-subscription";
const SERVICE_WORKER_URL = "/sw.js";

let registrationInProgress = false;

/*
|--------------------------------------------------------------------------
| HELPER: BACA RESPONS SERVER
|--------------------------------------------------------------------------
*/

async function readJsonResponse(response) {
    const responseText = await response.text();

    if (!responseText) {
        return {};
    }

    try {
        return JSON.parse(responseText);
    } catch {
        throw new Error(
            `Respons server bukan JSON. HTTP ${response.status}. ` +
            "Periksa apakah route Laravel mengarah ke halaman login atau error."
        );
    }
}

/*
|--------------------------------------------------------------------------
| HELPER: DEVICE ID
|--------------------------------------------------------------------------
*/

function getDeviceId() {
    const storageKey = "siafi_device_id";

    let deviceId = localStorage.getItem(storageKey);

    if (!deviceId) {
        if (typeof crypto.randomUUID !== "function") {
            throw new Error(
                "Browser tidak mendukung pembuatan ID perangkat."
            );
        }

        deviceId = `dev-${crypto.randomUUID()}`;

        localStorage.setItem(storageKey, deviceId);
    }

    return deviceId;
}

/*
|--------------------------------------------------------------------------
| HELPER: CSRF TOKEN
|--------------------------------------------------------------------------
*/

function getCsrfToken() {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!csrfToken) {
        throw new Error(
            "CSRF token tidak ditemukan. Periksa meta csrf-token pada layout."
        );
    }

    return csrfToken;
}

/*
|--------------------------------------------------------------------------
| HELPER: VALIDASI BROWSER
|--------------------------------------------------------------------------
*/

function checkBrowserSupport() {
    if (!("serviceWorker" in navigator)) {
        throw new Error(
            "Browser tidak mendukung Service Worker."
        );
    }

    if (!("Notification" in window)) {
        throw new Error(
            "Browser tidak mendukung Notification API."
        );
    }

    if (!("PushManager" in window)) {
        throw new Error(
            "Browser tidak mendukung Push Manager."
        );
    }

    if (!window.isSecureContext) {
        throw new Error(
            "Push Notification membutuhkan HTTPS atau localhost."
        );
    }

    if (!VAPID_KEY) {
        throw new Error(
            "VAPID Public Key belum dikonfigurasi."
        );
    }
}

/*
|--------------------------------------------------------------------------
| FUNGSI UTAMA: REGISTRASI PUSH GURU
|--------------------------------------------------------------------------
*/

export async function registerGuruPush() {
    if (registrationInProgress) {
        throw new Error(
            "Proses aktivasi notifikasi sedang berlangsung."
        );
    }

    registrationInProgress = true;

    try {
        console.info("[SIAFI PUSH] Memulai registrasi notifikasi.");

        // 1. Validasi browser
        checkBrowserSupport();

        // 2. Meminta izin notifikasi
        let permission = Notification.permission;

        if (permission !== "granted") {
            permission = await Notification.requestPermission();
        }

        if (permission !== "granted") {
            throw new Error(
                "Izin notifikasi tidak diberikan oleh pengguna."
            );
        }

        console.info("[SIAFI PUSH] Izin notifikasi diberikan.");

        // 3. Inisialisasi Firebase Messaging
        const messaging = await getFirebaseMessaging();

        if (!messaging) {
            throw new Error(
                "Firebase Messaging tidak tersedia pada browser ini."
            );
        }

        console.info("[SIAFI PUSH] Firebase Messaging berhasil diinisialisasi.");

        // 4. Daftarkan satu Service Worker utama
        const registration = await navigator.serviceWorker.register(
            SERVICE_WORKER_URL,
            {
                scope: "/",
            }
        );

        await navigator.serviceWorker.ready;

        console.info(
            "[SIAFI PUSH] Service Worker berhasil didaftarkan."
        );

        // 5. Ambil FCM Token dari Firebase
        const fcmToken = await getToken(messaging, {
            vapidKey: VAPID_KEY,
            serviceWorkerRegistration: registration,
        });

        if (!fcmToken || typeof fcmToken !== "string") {
            throw new Error(
                "Firebase gagal menghasilkan FCM Token."
            );
        }

        console.info(
            "[SIAFI PUSH] FCM Token berhasil diperoleh. Panjang:",
            fcmToken.length
        );

        // 6. Ambil Web Push Subscription dari Service Worker
        const pushSubscription =
            await registration.pushManager.getSubscription();

        if (!pushSubscription) {
            throw new Error(
                "Push Subscription tidak ditemukan setelah Firebase menghasilkan token."
            );
        }

        const subscription = {
            ...pushSubscription.toJSON(),
            contentEncoding:
                PushManager.supportedContentEncodings?.[0] ||
                "aes128gcm",
        };

        // 7. Validasi subscription sebelum dikirim
        if (
            !subscription.endpoint ||
            !subscription.keys ||
            !subscription.keys.p256dh ||
            !subscription.keys.auth
        ) {
            throw new Error(
                "Data Push Subscription tidak lengkap."
            );
        }

        // 8. Siapkan payload sesuai backend Laravel
        const payload = {
            device_id: getDeviceId(),
            nama_perangkat: navigator.userAgent,
            fcm_token: fcmToken,
            subscription: subscription,
        };

        console.info("[SIAFI PUSH] Payload siap dikirim:", {
            device_id: payload.device_id,
            nama_perangkat: payload.nama_perangkat,
            fcm_token_present: Boolean(payload.fcm_token),
            fcm_token_length: payload.fcm_token.length,
            subscription_present: Boolean(payload.subscription),
            endpoint_present: Boolean(payload.subscription.endpoint),
        });

        // 9. Kirim request ke controller Laravel
        console.info(
            "[SIAFI PUSH] Mengirim POST:",
            REGISTER_URL
        );

        const response = await fetch(REGISTER_URL, {
            method: "POST",

            credentials: "same-origin",

            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": getCsrfToken(),
                "X-Requested-With": "XMLHttpRequest",
            },

            body: JSON.stringify(payload),
        });

        // 10. Baca respons Laravel
        const result = await readJsonResponse(response);

        if (!response.ok) {
            const validationErrors = result.errors
                ? Object.values(result.errors)
                    .flat()
                    .join(" ")
                : "";

            throw new Error(
                result.message ||
                validationErrors ||
                `Gagal menyimpan registrasi push. HTTP ${response.status}.`
            );
        }

        // 11. Berhasil
        console.info(
            "[SIAFI PUSH] Registrasi berhasil disimpan ke Laravel.",
            {
                http_status: response.status,
                device_id: result.device_id || payload.device_id,
                message: result.message || "Berhasil",
            }
        );

        return {
            success: true,
            message: result.message || "Notifikasi berhasil diaktifkan.",
            device_id: result.device_id || payload.device_id,
            fcm_token: fcmToken,
        };

    } catch (error) {
        console.error(
            "[SIAFI PUSH] Registrasi gagal:",
            error
        );

        throw error;

    } finally {
        registrationInProgress = false;
    }
}

/*
|--------------------------------------------------------------------------
| HUBUNGKAN KE LAYOUT BLADE
|--------------------------------------------------------------------------
| Layout dapat memanggil:
| window.registerGuruPush()
|--------------------------------------------------------------------------
*/

if (typeof window !== "undefined") {
    window.registerGuruPush = registerGuruPush;
}

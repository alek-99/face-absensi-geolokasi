import { initializeApp, getApps, getApp } from "firebase/app";
import { getMessaging, isSupported } from "firebase/messaging";

const firebaseConfig = {
    apiKey: "AIzaSyAGvBgOnO6SrsMWO0DWMVVAn2CgQ8P0QiU",
    authDomain: "faceid-b6868.firebaseapp.com",
    projectId: "faceid-b6868",
    storageBucket: "faceid-b6868.firebasestorage.app",
    messagingSenderId: "962803674925",
    appId: "1:962803674925:web:a7530c6501a8976c80ada4",
    measurementId: "G-1DXECD3053",
};

const app = getApps().length ? getApp() : initializeApp(firebaseConfig);

export async function getFirebaseMessaging() {
    try {
        if (!(await isSupported())) {
            return null;
        }

        return getMessaging(app);
    } catch (error) {
        console.error("Firebase Messaging tidak dapat diinisialisasi:", error);
        return null;
    }
}

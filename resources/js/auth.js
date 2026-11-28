import {
    GoogleAuthProvider,
    signInWithPopup
} from "firebase/auth";

import { auth } from "./firebase";

const tombolGoogle = document.getElementById("login-google");
const pesanError = document.getElementById("google-login-error");

if (tombolGoogle) {
    tombolGoogle.addEventListener("click", async function () {

        try {
            tombolGoogle.disabled = true;
            tombolGoogle.innerText = "Menghubungkan...";

            // 1. Login menggunakan Google Firebase
            const provider = new GoogleAuthProvider();

            const result = await signInWithPopup(auth, provider);

            // 2. Ambil Firebase ID Token
            const idToken = await result.user.getIdToken();

            // 3. Kirim token ke Laravel
            const response = await fetch(tombolGoogle.dataset.url, {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content")
                },

                body: JSON.stringify({
                    id_token: idToken
                })
            });

            const data = await response.json();

            // 4. Periksa hasil autentikasi Laravel
            if (!response.ok) {
                throw new Error(
                    data.message || "Login Google gagal."
                );
            }

            // 5. Masuk ke dashboard
            window.location.href = data.redirect;

        } catch (error) {

            console.error("Google Login Error:", error);

            if (pesanError) {
                pesanError.textContent = error.message;
            }

            tombolGoogle.disabled = false;
            tombolGoogle.innerText = "Lanjutkan dengan Google";
        }
    });
}

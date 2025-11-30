import "./bootstrap";

// ==================================
// 1. Import Echo & Pusher (NPM Build)
// ==================================
import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

// ==================================
// 2. Setup Audio Notifikasi
// ==================================
const chime = new Audio(
    "https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.m4a"
);

const VIDEO_CONFIG_ENDPOINT = "http://localhost:8002/settings/video";

async function refreshPromoVideo() {
    const iframe = document.getElementById("promoVideo");
    if (!iframe || !window.axios) return;

    try {
        const res = await window.axios.get(VIDEO_CONFIG_ENDPOINT);
        const src = res.data?.data?.value?.trim() || iframe.dataset.defaultSrc || iframe.src;
        iframe.src = src;
    } catch (error) {
        console.error("Gagal memuat video promosi:", error);
    }
}

document.addEventListener("DOMContentLoaded", refreshPromoVideo);

// ==================================
// 3. Setup WebSocket Client (Reverb)
// ==================================
window.Echo = new Echo({
    broadcaster: "reverb",
    key: "bweuhq9q6bo4u4ygr9fz", // Sesuaikan dengan REVERB_APP_KEY kamu
    wsHost: "localhost", // GANTI kalau service display beda mesin
    wsPort: 8080,
    wssPort: 8080,
    forceTLS: false,
    enabledTransports: ["ws"], // Tidak perlu wss untuk local
});

// Debug apakah websocket connect
console.log("Echo loaded:", window.Echo);

// ==================================
// 4. Listen Event Dari Reverb
// ==================================
window.Echo.channel("public-queue").listen("queue.updated", (e) => {
    console.log("Tiket baru diterima:", e);

    const ticket = e.ticket;
    if (!ticket) {
        console.warn("Event tanpa ticket!");
        return;
    }

    if (ticket.session === "A")
        updateDisplay("sessionA", ticket.queue_number, "cardA");

    if (ticket.session === "B")
        updateDisplay("sessionB", ticket.queue_number, "cardB");

    // Play Sound
    chime.currentTime = 0;
    chime
        .play()
        .catch((err) =>
            console.log("Klik layar sekali agar suara keluar:", err)
        );
});

// ==================================
// 5. Fungsi Update UI Display
// ==================================
function updateDisplay(elementId, number, cardId) {
    const el = document.getElementById(elementId);
    const card = document.getElementById(cardId);

    if (!el || !card) return;

    el.innerText = number;

    // Animasi blink
    card.classList.add("blink-bg");
    setTimeout(() => card.classList.remove("blink-bg"), 5000);
}

// ==================================
// 6. Jam Digital (Clock + Tanggal)
// ==================================
setInterval(() => {
    let now = new Date();

    const clock = document.getElementById("clock");
    const date = document.getElementById("date");

    if (!clock || !date) return;

    clock.innerText = now.toLocaleTimeString("id-ID", { hour12: false });
    date.innerText = now.toLocaleDateString("id-ID", {
        weekday: "long",
        year: "numeric",
        month: "long",
        day: "numeric",
    });
}, 1000);

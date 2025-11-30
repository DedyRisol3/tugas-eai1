import "./bootstrap";

import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

// Setup Echo dengan Reverb
window.Echo = new Echo({
    broadcaster: "reverb",
    key: "bweuhq9q6bo4u4ygr9fz",
    wsHost: "localhost",
    wsPort: 8080,
    wssPort: 8080,
    forceTLS: false,
    enabledTransports: ["ws"],
});

// Debug koneksi
window.Echo.connector.pusher.connection.bind("state_change", (state) => {
    console.log("WS STATE:", state);
});

window.Echo.connector.pusher.connection.bind("error", (err) => {
    console.log("WS ERROR:", err);
});

// Listener Event
window.Echo.channel("public-queue").listen("queue.updated", (e) => {
    console.log("Realtime Event (Admin):", e);

    // Jalankan update dashboard
    if (typeof loadDashboard === "function") {
        loadDashboard();
    }
});

console.log("ADMIN Echo Loaded:", window.Echo);

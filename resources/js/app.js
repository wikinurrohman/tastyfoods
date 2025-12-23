import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;

/**
 * ===============================
 * START ALPINE
 * ===============================
 */
Alpine.start();

/**
 * ===============================
 * REGISTER SERVICE WORKER (PWA)
 * ===============================
 * WAJIB agar:
 * - cache jalan
 * - image bisa offline
 * - install PWA muncul
 */
if ("serviceWorker" in navigator) {
    window.addEventListener("load", () => {
        navigator.serviceWorker
            .register("/sw.js")
            .then((registration) => {
                console.log(
                    "✅ Service Worker registered:",
                    registration.scope
                );
            })
            .catch((error) => {
                console.error("❌ Service Worker registration failed:", error);
            });
    });
}

/**
 * ===============================
 * OPTIONAL: DETEKSI ONLINE / OFFLINE
 * ===============================
 * Bisa kamu pakai di UI (badge offline, dll)
 */
window.addEventListener("online", () => {
    console.log("🌐 Kembali online");
});

window.addEventListener("offline", () => {
    console.log("📴 Kamu sedang offline");
});

// ===============================
// CHATBOT TOGGLE
// ===============================
/** window.addEventListener("load", () => {
    const btn = document.getElementById("chatbot-btn");
    const popup = document.getElementById("chatbot-popup");
    const close = document.getElementById("chatbot-close");

    if (!btn || !popup || !close) return;

    btn.onclick = () => (popup.style.display = "block");
    close.onclick = () => (popup.style.display = "none");
});*/

document.addEventListener("DOMContentLoaded", () => {
    const btn = document.getElementById("chatbot-btn");
    const popup = document.getElementById("chatbot-popup");
    const close = document.getElementById("chatbot-close");
    const input = document.getElementById("chat-input");
    const send = document.getElementById("chat-send");
    const chatbox = document.getElementById("chatbox");

    if (!btn || !popup || !close || !input || !send || !chatbox) return;

    // Tombol buka/tutup popup
    btn.onclick = () => (popup.style.display = "flex");
    close.onclick = () => (popup.style.display = "none");

    // Fungsi format jawaban AI
    function formatAiResponse(text) {
        // Bold: **kata** -> <strong>kata</strong>
        let formatted = text.replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>");
        // Poin daftar: "1. ", "2. " -> tambahkan <br> dan bold nomor
        formatted = formatted.replace(
            /(\d+)\.\s/g,
            "<br><strong>$1.</strong> "
        );
        // Garis baru manual: \n -> <br>
        formatted = formatted.replace(/\n/g, "<br>");
        return formatted;
    }

    // Fungsi menambahkan bubble AI
    function appendBotMessage(text) {
        const bubble = document.createElement("div");
        bubble.classList.add("bubble", "bot");
        bubble.innerHTML = formatAiResponse(text);
        chatbox.appendChild(bubble);
        scrollToBottom();
    }

    // Fungsi scroll otomatis
    function scrollToBottom() {
        requestAnimationFrame(() => {
            chatbox.scrollTop = chatbox.scrollHeight;
        });
    }

    // Fungsi kirim pesan
    async function sendMessage() {
        const text = input.value.trim();
        if (!text) return;

        // Bubble user
        const userBubble = document.createElement("div");
        userBubble.className = "bubble user";
        userBubble.textContent = text;
        chatbox.appendChild(userBubble);
        input.value = "";
        scrollToBottom();

        // Bubble typing
        const typing = document.createElement("div");
        typing.className = "bubble bot";
        typing.textContent = "Sedang mengetik...";
        chatbox.appendChild(typing);
        scrollToBottom();

        try {
            const res = await fetch("/gemini-chat", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                body: JSON.stringify({ message: text }),
            });

            const data = await res.json();
            typing.remove();

            appendBotMessage(data.reply);
        } catch {
            typing.remove();
            const err = document.createElement("div");
            err.className = "bubble bot";
            err.textContent = "Terjadi kesalahan 😢";
            chatbox.appendChild(err);
            scrollToBottom();
        }
    }

    // Event klik tombol kirim & enter
    send.onclick = sendMessage;
    input.addEventListener("keydown", (e) => {
        if (e.key === "Enter") sendMessage();
    });
});

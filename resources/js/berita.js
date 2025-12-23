// public/js/berita.js
document.addEventListener("DOMContentLoaded", function () {
    const loadMoreButton = document.getElementById("load-more");
    const beritaContainer = document.getElementById("berita-container");

    if (loadMoreButton && beritaContainer) {
        loadMoreButton.addEventListener("click", function () {
            const button = this;
            const page = parseInt(button.getAttribute("data-page")) + 1;
            const url = button.getAttribute("data-url");

            // Nonaktifkan tombol saat loading
            button.disabled = true;
            button.textContent = "Loading...";

            fetch(`${url}?page=${page}`, {
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
            })
                .then((response) => response.json())
                .then((data) => {
                    // Tambahkan berita baru ke container
                    beritaContainer.insertAdjacentHTML("beforeend", data.html);
                    button.setAttribute("data-page", page);

                    // Aktifkan kembali tombol
                    button.disabled = false;
                    button.textContent = "Load More";

                    // Sembunyikan tombol jika tidak ada lagi data
                    if (!data.hasMore) {
                        button.style.display = "none";
                    }
                })
                .catch((error) => {
                    onsole.error("Error:", error);
                    alert("Gagal memuat berita. Silakan coba lagi.");
                    button.disabled = false;
                    button.textContent = "Load More";
                });
        });
    }
});

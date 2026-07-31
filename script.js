document.addEventListener("DOMContentLoaded", () => {
    
    // --- 1. Konfigurasi Mode Terang / Gelap (Light & Dark Mode) ---
    const themeBtn = document.getElementById("theme-toggle");
    const themeIcon = document.getElementById("theme-icon");
    const htmlElement = document.documentElement;

    // Cek preferensi tema sebelumnya di localStorage
    const savedTheme = localStorage.getItem("theme");
    if (savedTheme) {
        htmlElement.setAttribute("data-theme", savedTheme);
        themeIcon.textContent = savedTheme === "dark" ? "☀️" : "🌙";
    }

    themeBtn.addEventListener("click", () => {
        let currentTheme = htmlElement.getAttribute("data-theme");
        let newTheme = currentTheme === "light" ? "dark" : "light";
        
        htmlElement.setAttribute("data-theme", newTheme);
        themeIcon.textContent = newTheme === "dark" ? "☀️" : "🌙";
        localStorage.setItem("theme", newTheme);
    });

    // --- 2. Animasi Scroll (Fade In) ---
    const faders = document.querySelectorAll(".fade-in");
    const appearOptions = {
        threshold: 0.15,
        rootMargin: "0px 0px -50px 0px"
    };

    const appearOnScroll = new IntersectionObserver(function(entries, observer) {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("appear");
            observer.unobserve(entry.target);
        });
    }, appearOptions);

    faders.forEach(fader => {
        appearOnScroll.observe(fader);
    });

    // --- 3. Logika Modal Box Portofolio (Dengan Tautan) ---
    const modal = document.getElementById("project-modal");
    const closeModal = document.querySelector(".close-modal");
    const detailButtons = document.querySelectorAll(".btn-detail");

    // Elemen dalam modal
    const modalImg = document.getElementById("modal-img");
    const modalTitle = document.getElementById("modal-title");
    const modalRole = document.getElementById("modal-role");
    const modalDesc = document.getElementById("modal-desc");
    const modalTags = document.getElementById("modal-tags");
    const modalLinkContainer = document.getElementById("modal-link-container");
    const modalLinkBtn = document.getElementById("modal-link-btn");

    // Saat tombol "Lihat Detail" ditekan
    detailButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            // Ambil atribut data dari HTML
            const title = this.getAttribute("data-title");
            const desc = this.getAttribute("data-desc");
            const role = this.getAttribute("data-role");
            const tags = this.getAttribute("data-tags");
            const image = this.getAttribute("data-image");
            const link = this.getAttribute("data-link");

            // Masukkan data ke dalam modal
            modalTitle.textContent = title;
            modalDesc.textContent = desc;
            modalRole.textContent = role;
            modalImg.src = image;

            // Bersihkan dan masukkan tags baru
            modalTags.innerHTML = "";
            if(tags) {
                const tagsArray = tags.split(", ");
                tagsArray.forEach(tag => {
                    const span = document.createElement("span");
                    span.textContent = tag;
                    modalTags.appendChild(span);
                });
            }

            // Tampilkan tombol Tautan/Demo jika tersedia
            if (link && link.trim() !== "") {
                modalLinkContainer.style.display = "block";
                modalLinkBtn.href = link;
            } else {
                modalLinkContainer.style.display = "none";
                modalLinkBtn.href = "#";
            }

            // Tampilkan modal
            modal.classList.add("show");
        });
    });

    // Tutup modal saat klik tombol (x)
    closeModal.addEventListener("click", () => {
        modal.classList.remove("show");
    });

    // Tutup modal jika user klik area gelap di luar kotak putih
    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.classList.remove("show");
        }
    });

});
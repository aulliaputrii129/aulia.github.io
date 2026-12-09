document.addEventListener("DOMContentLoaded", () => {
    
    // --- 1. Konfigurasi Mode Terang / Gelap (Light & Dark Mode) ---
    const themeBtn = document.getElementById("theme-toggle");
    const themeIcon = document.getElementById("theme-icon");
    const htmlElement = document.documentElement;

    const sunIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>`;
    const moonIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`;

    // Cek preferensi tema sebelumnya di localStorage
    const savedTheme = localStorage.getItem("theme");
    if (savedTheme) {
        htmlElement.setAttribute("data-theme", savedTheme);
        themeIcon.innerHTML = savedTheme === "dark" ? sunIcon : moonIcon;
    }

    themeBtn.addEventListener("click", () => {
        let currentTheme = htmlElement.getAttribute("data-theme");
        let newTheme = currentTheme === "light" ? "dark" : "light";
        
        htmlElement.setAttribute("data-theme", newTheme);
        themeIcon.innerHTML = newTheme === "dark" ? sunIcon : moonIcon;
        localStorage.setItem("theme", newTheme);
    });

    // --- 2. Menu Navigasi Mobile ---
    const menuBtn = document.getElementById("menu-toggle");
    const navLinks = document.getElementById("nav-links");

    if (menuBtn && navLinks) {
        menuBtn.addEventListener("click", () => {
            const isOpen = navLinks.classList.toggle("open");
            menuBtn.setAttribute("aria-expanded", String(isOpen));
        });

        navLinks.querySelectorAll("a").forEach(link => {
            link.addEventListener("click", () => {
                navLinks.classList.remove("open");
                menuBtn.setAttribute("aria-expanded", "false");
            });
        });

        document.addEventListener("click", (e) => {
            if (!navLinks.classList.contains("open")) return;
            if (!navLinks.contains(e.target) && !menuBtn.contains(e.target)) {
                navLinks.classList.remove("open");
                menuBtn.setAttribute("aria-expanded", "false");
            }
        });
    }

    // --- 3. Animasi Scroll (Staggered Reveal, Progress Bar & Scroll-Spy) ---
    const prefersReducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const progressBar = document.getElementById("scroll-progress");

    // Kelompokkan elemen untuk efek muncul bertahap (stagger) yang rapi
    const heroTargets = [
        document.querySelector(".hero-content"),
        document.querySelector(".hero-image-wrapper")
    ].filter(Boolean);

    const staggerGroups = [
        document.querySelectorAll(".about-grid .surface-card"),
        document.querySelectorAll(".skills-grid .skill-card"),
        document.querySelectorAll(".org-grid .surface-card"),
        document.querySelectorAll(".cert-grid .cert-card"),
        document.querySelectorAll(".project-grid .project-card"),
        document.querySelectorAll(".timeline .timeline-item")
    ];

    const singleTargets = document.querySelectorAll(".section-header");

    const revealElements = [];

    heroTargets.forEach((el, idx) => {
        el.style.setProperty("--reveal-delay", `${idx * 120}ms`);
        el.classList.add("scroll-reveal");
        revealElements.push(el);
    });

    staggerGroups.forEach(group => {
        group.forEach((el, idx) => {
            el.style.setProperty("--reveal-delay", `${Math.min(idx, 5) * 85}ms`);
            el.classList.add("scroll-reveal");
            revealElements.push(el);
        });
    });

    singleTargets.forEach(el => {
        el.classList.add("scroll-reveal");
        revealElements.push(el);
    });

    const markVisible = (el) => {
        if (el.classList.contains("is-visible")) return;
        el.classList.add("is-visible");
        const delayMs = parseInt(el.style.getPropertyValue("--reveal-delay") || "0", 10);
        window.setTimeout(() => {
            el.classList.add("reveal-done");
        }, delayMs + 680);
    };

    if (prefersReducedMotion || !("IntersectionObserver" in window)) {
        revealElements.forEach(el => {
            el.classList.add("is-visible", "reveal-done");
        });
    } else {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                markVisible(entry.target);
                observer.unobserve(entry.target);
            });
        }, {
            threshold: 0.05,
            rootMargin: "0px 0px -10px 0px"
        });

        revealElements.forEach(el => revealObserver.observe(el));

        // Pastikan elemen yang sudah berada di viewport langsung muncul
        requestAnimationFrame(() => {
            heroTargets.forEach(el => {
                markVisible(el);
                revealObserver.unobserve(el);
            });
        });
    }

    // Progress bar & sorotan menu navigasi aktif saat scroll
    const sections = document.querySelectorAll("section[id], footer[id]");
    const navAnchors = document.querySelectorAll(".nav-links a[href^='#']");
    let isTicking = false;

    const updateOnScroll = () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;

        if (progressBar && docHeight > 0) {
            const progress = Math.min(Math.max(scrollTop / docHeight, 0), 1);
            progressBar.style.transform = `scaleX(${progress})`;
        }

        // Pengaman: pastikan elemen yang masuk viewport atau saat di bagian bawah selalu muncul
        const scrollBottom = scrollTop + window.innerHeight >= document.documentElement.scrollHeight - 40;
        revealElements.forEach(el => {
            if (el.classList.contains("is-visible")) return;
            const rect = el.getBoundingClientRect();
            if (scrollBottom || rect.top < window.innerHeight - 10) {
                markVisible(el);
            }
        });

        let currentId = "home";

        if (scrollBottom) {
            currentId = "contact";
        } else {
            sections.forEach(sec => {
                const top = sec.offsetTop - 130;
                if (scrollTop >= top) {
                    currentId = sec.getAttribute("id");
                }
            });
        }

        navAnchors.forEach(anchor => {
            anchor.classList.toggle("active", anchor.getAttribute("href") === `#${currentId}`);
        });

        isTicking = false;
    };

    window.addEventListener("scroll", () => {
        if (!isTicking) {
            requestAnimationFrame(updateOnScroll);
            isTicking = true;
        }
    }, { passive: true });

    updateOnScroll();

    // --- 3. Logika Modal Box Portofolio (Dengan Tautan) ---
    const modal = document.getElementById("project-modal");
    const closeModal = document.querySelector(".close-modal");
    const detailButtons = document.querySelectorAll(".btn-detail");

    // Elemen dalam modal
    const modalLayout = document.getElementById("modal-layout");
    const modalImg = document.getElementById("modal-img");
    const modalTitle = document.getElementById("modal-title");
    const modalRole = document.getElementById("modal-role");
    const modalDesc = document.getElementById("modal-desc");
    const modalTags = document.getElementById("modal-tags");
    const modalLinkContainer = document.getElementById("modal-link-container");
    const modalLinkBtn = document.getElementById("modal-link-btn");

    if (modalImg && modalLayout) {
        modalImg.addEventListener("error", () => {
            modalLayout.classList.add("no-image");
        });
        modalImg.addEventListener("load", () => {
            modalLayout.classList.remove("no-image");
        });
    }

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
            if (image && image.trim() !== "") {
                modalLayout.classList.remove("no-image");
                modalImg.src = image;
            } else {
                modalLayout.classList.add("no-image");
                modalImg.removeAttribute("src");
            }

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

    // Tutup modal jika user klik area gelap di luar kotak atau tekan Escape
    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.classList.remove("show");
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && modal.classList.contains("show")) {
            modal.classList.remove("show");
        }
    });

});
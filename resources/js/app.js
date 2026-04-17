/**
 * SGI Landing Page — JavaScript
 * Handles: Navbar scroll, IntersectionObserver animations,
 *          Animated counters, Tracking demo, Language switcher
 */

import "./bootstrap";
import axios from "axios";

/* ==========================================================================
 * Axios Configuration — Laravel API Integration Points
 * ========================================================================== */
axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";
axios.defaults.headers.common["Accept"] = "application/json";

const csrfToken = document.querySelector('meta[name="csrf-token"]');
if (csrfToken) {
    axios.defaults.headers.common["X-CSRF-TOKEN"] =
        csrfToken.getAttribute("content");
}

// -------------------------------------------------------------------------
// API Helper — prepared for Laravel backend integration
// -------------------------------------------------------------------------
export const api = {
    /**
     * Check registration status by registration code
     * @param {string} registrationCode
     */
    trackRegistrationStatus: (registrationCode) =>
        axios.get("/registration-status", {
            params: {
                code: registrationCode,
            },
        }),

    /**
     * Submit vendor registration (integrates with Filament public form)
     * @param {Object} formData
     */
    registerVendor: (formData) => axios.post("/api/vendor/register", formData),

    /**
     * Request a demo/contact
     * @param {Object} data
     */
    requestDemo: (data) => axios.post("/api/demo/request", data),
};

/* ==========================================================================
 * DOM Ready
 * ========================================================================== */
document.addEventListener("DOMContentLoaded", () => {
    initNavbar();
    initActiveNavSections();
    initScrollReveal();
    initAnimatedCounters();
    initTrackingDemo();
    initLanguageSwitcher();
    initMobileMenu();
    initSmoothScroll();
});

/* ==========================================================================
 * Navbar — Scroll-aware sticky header
 * ========================================================================== */
function initNavbar() {
    const navbar = document.getElementById("sgi-navbar");
    if (!navbar) return;

    const handleScroll = () => {
        if (window.scrollY > 20) {
            navbar.classList.add("scrolled");
        } else {
            navbar.classList.remove("scrolled");
        }
    };

    window.addEventListener("scroll", handleScroll, { passive: true });
    handleScroll(); // Run once on load
}

/* ==========================================================================
 * Active Nav Section Highlight
 * ========================================================================== */
function initActiveNavSections() {
    const navLinks = Array.from(
        document.querySelectorAll('.nav-link[href^="#"]'),
    );
    if (!navLinks.length) return;

    const sections = navLinks
        .map((link) => {
            const targetId = link.getAttribute("href");
            if (!targetId || targetId === "#") return null;
            const target = document.querySelector(targetId);
            return target instanceof HTMLElement ? target : null;
        })
        .filter(Boolean);

    if (!sections.length) return;

    const setActive = (sectionId) => {
        navLinks.forEach((link) => {
            const isActive = link.getAttribute("href") === `#${sectionId}`;
            link.classList.toggle("active", isActive);
            if (isActive) {
                link.setAttribute("aria-current", "page");
            } else {
                link.removeAttribute("aria-current");
            }
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting && entry.target.id) {
                    setActive(entry.target.id);
                }
            });
        },
        {
            threshold: 0.35,
            rootMargin: "-35% 0px -45% 0px",
        },
    );

    sections.forEach((section) => observer.observe(section));

    const hash = window.location.hash?.replace("#", "");
    if (hash) {
        setActive(hash);
    } else if (sections[0]?.id) {
        setActive(sections[0].id);
    }
}

/* ==========================================================================
 * Scroll Reveal — IntersectionObserver for section animations
 * ========================================================================== */
function initScrollReveal() {
    const revealElements = document.querySelectorAll(
        ".reveal, .reveal-left, .reveal-right",
    );

    if (!revealElements.length) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("revealed");
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.12,
            rootMargin: "0px 0px -60px 0px",
        },
    );

    revealElements.forEach((el) => observer.observe(el));
}

/* ==========================================================================
 * Animated Counters — Number roll-up on scroll-into-view
 * ========================================================================== */
function initAnimatedCounters() {
    const counters = document.querySelectorAll("[data-counter]");
    if (!counters.length) return;

    const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);

    const animateCounter = (el) => {
        const target = parseFloat(el.dataset.counter);
        const suffix = el.dataset.suffix || "";
        const prefix = el.dataset.prefix || "";
        const decimals = el.dataset.decimals
            ? parseInt(el.dataset.decimals)
            : 0;
        const duration = 2000;
        const start = performance.now();

        const tick = (now) => {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            const eased = easeOutCubic(progress);
            const current = eased * target;

            el.textContent = prefix + current.toFixed(decimals) + suffix;

            if (progress < 1) {
                requestAnimationFrame(tick);
            } else {
                el.textContent = prefix + target.toFixed(decimals) + suffix;
            }
        };

        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.5 },
    );

    counters.forEach((el) => observer.observe(el));
}

/* ==========================================================================
 * Tracking Demo Widget — Interactive shipment tracker mockup
 * ========================================================================== */
function initTrackingDemo() {
    const form = document.getElementById("tracking-form");
    const input = document.getElementById("tracking-input");
    const result = document.getElementById("tracking-result");
    const loader = document.getElementById("tracking-loader");
    const errorMsg = document.getElementById("tracking-error");

    if (!form || !input || !result) return;

    const formatDateTime = (isoString) => {
        if (!isoString) return "-";

        const date = new Date(isoString);
        if (Number.isNaN(date.getTime())) return "-";

        return new Intl.DateTimeFormat("id-ID", {
            dateStyle: "medium",
            timeStyle: "short",
        }).format(date);
    };

    const normalizeTimelineDot = (state) => {
        if (state === "complete") return "complete";
        if (state === "active") return "active";
        if (state === "hold") return "hold";
        return "pending";
    };

    const normalizeBadgeTone = (tone) => {
        if (["pending", "approved", "rejected", "hold"].includes(tone)) {
            return tone;
        }

        return "pending";
    };

    const renderRegistrationStatus = (registration) => {
        const progress = Number.parseInt(registration.progress, 10);
        const safeProgress = Number.isFinite(progress)
            ? Math.max(0, Math.min(100, progress))
            : 0;

        const badgeTone = normalizeBadgeTone(registration.badge_tone);
        const timeline = Array.isArray(registration.timeline)
            ? registration.timeline
            : [];

        result.innerHTML = `
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="text-xs font-mono" style="color:#475569">Kode Registrasi</p>
                        <p class="text-sm font-bold mt-0.5" style="color:#F1F5F9" data-slot="registration-code"></p>
                    </div>
                    <span class="tracking-status-badge" data-slot="status-label"></span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl" style="background:rgba(30,41,59,0.6);border:1px solid rgba(51,65,85,0.4)">
                        <p class="text-xs" style="color:#475569">Nama Vendor</p>
                        <p class="text-sm font-semibold mt-0.5" style="color:#CBD5E1" data-slot="vendor-name"></p>
                    </div>
                    <div class="p-3 rounded-xl" style="background:rgba(30,41,59,0.6);border:1px solid rgba(51,65,85,0.4)">
                        <p class="text-xs" style="color:#475569">Tahap Saat Ini</p>
                        <p class="text-sm font-semibold mt-0.5" style="color:#CBD5E1" data-slot="current-stage"></p>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs mb-2" style="color:#64748B">
                        <span data-slot="stage-description"></span>
                        <span data-slot="progress-value"></span>
                    </div>
                    <div class="w-full rounded-full overflow-hidden" style="height:6px;background:rgba(30,41,59,0.8)">
                        <div class="h-full rounded-full transition-all duration-1000"
                             style="width:0%;background:linear-gradient(90deg,#F59E0B,#D97706)"
                             data-progress-bar>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl" style="background:rgba(15,23,42,0.65);border:1px solid rgba(51,65,85,0.45)">
                        <p class="text-xs" style="color:#475569">Dikirim</p>
                        <p class="text-sm font-semibold mt-0.5" style="color:#CBD5E1" data-slot="submitted-at"></p>
                    </div>
                    <div class="p-3 rounded-xl" style="background:rgba(15,23,42,0.65);border:1px solid rgba(51,65,85,0.45)">
                        <p class="text-xs" style="color:#475569">Update Terakhir</p>
                        <p class="text-sm font-semibold mt-0.5" style="color:#CBD5E1" data-slot="updated-at"></p>
                    </div>
                </div>
                <div class="space-y-0 pt-2">
                    <p class="text-xs font-semibold mb-3" style="color:#475569;text-transform:uppercase;letter-spacing:0.06em">Timeline Verifikasi</p>
                    <div data-slot="timeline-list"></div>
                </div>
            </div>
        `;

        const setSlotText = (slot, value) => {
            const node = result.querySelector(`[data-slot="${slot}"]`);
            if (!node) return;

            node.textContent = value;
        };

        setSlotText("registration-code", registration.code || "-");
        setSlotText("status-label", registration.status_label || "Pending");
        setSlotText("vendor-name", registration.vendor_name || "-");
        setSlotText("current-stage", registration.stage || "-");
        setSlotText(
            "stage-description",
            registration.stage_description || "Progres registrasi",
        );
        setSlotText("progress-value", `${safeProgress}%`);
        setSlotText("submitted-at", formatDateTime(registration.submitted_at));
        setSlotText("updated-at", formatDateTime(registration.updated_at));

        const statusNode = result.querySelector('[data-slot="status-label"]');
        if (statusNode) {
            statusNode.classList.add(badgeTone);
        }

        const progressBar = result.querySelector("[data-progress-bar]");
        if (progressBar) {
            progressBar.dataset.progressBar = `${safeProgress}`;
        }

        const timelineContainer = result.querySelector('[data-slot="timeline-list"]');

        if (timelineContainer) {
            timeline.forEach((event, index) => {
                const dotClass = normalizeTimelineDot(event.state);
                const textOpacity =
                    event.state === "pending" ? "opacity-50" : "opacity-100";
                const isLast = index === timeline.length - 1;

                const row = document.createElement("div");
                row.className = `flex items-start gap-3 ${textOpacity}`;

                const left = document.createElement("div");
                left.className = "flex flex-col items-center mt-1";

                const dot = document.createElement("div");
                dot.className = `tracking-timeline-dot ${dotClass}`;
                left.append(dot);

                if (!isLast) {
                    const line = document.createElement("div");
                    line.className = "w-px h-8 mt-1";
                    line.style.background = "rgba(51,65,85,0.5)";
                    left.append(line);
                }

                const body = document.createElement("div");
                body.className = "pb-2";

                const title = document.createElement("p");
                title.className = "text-sm font-semibold";
                title.style.color = "#F1F5F9";
                title.textContent = event.title || "Tahap";

                const description = document.createElement("p");
                description.className = "text-xs mt-0.5";
                description.style.color = "#64748B";
                description.textContent = event.description || "-";

                const time = document.createElement("p");
                time.className = "text-xs mt-0.5";
                time.style.color = "#475569";
                time.textContent = formatDateTime(event.at);

                body.append(title, description, time);
                row.append(left, body);
                timelineContainer.append(row);
            });
        }

        result.classList.remove("hidden");

        setTimeout(() => {
            const bar = result.querySelector("[data-progress-bar]");
            if (bar) bar.style.width = `${bar.dataset.progressBar}%`;
        }, 100);
    };

    const showError = (message) => {
        if (!errorMsg) return;

        errorMsg.textContent = message;
        errorMsg.classList.remove("hidden");
    };

    const resetError = () => {
        if (!errorMsg) return;

        errorMsg.classList.add("hidden");
        errorMsg.textContent = "";
    };

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        const registrationCode = input.value.trim();

        if (!registrationCode) {
            showError("Kode registrasi wajib diisi.");
            return;
        }

        if (loader) loader.classList.remove("hidden");
        resetError();
        result.classList.add("hidden");

        try {
            const response = await api.trackRegistrationStatus(registrationCode);
            const payload = response?.data?.data;

            if (!payload) {
                throw new Error("Data status registrasi tidak tersedia.");
            }

            renderRegistrationStatus(payload);
        } catch (err) {
            let message =
                "Status registrasi belum dapat ditampilkan. Silakan coba lagi.";

            if (axios.isAxiosError(err)) {
                message =
                    err.response?.data?.message ||
                    err.response?.data?.errors?.code?.[0] ||
                    message;
            } else if (err instanceof Error && err.message) {
                message = err.message;
            }

            showError(message);
        } finally {
            if (loader) loader.classList.add("hidden");
        }
    });

    // Populate demo tracking number on click of demo buttons
    document.querySelectorAll("[data-demo-track]").forEach((btn) => {
        btn.addEventListener("click", () => {
            if (input) {
                input.value = btn.dataset.demoTrack;
                form.dispatchEvent(new Event("submit"));
            }
        });
    });
}

/* ==========================================================================
 * Language Switcher — ID/EN toggle with localStorage persistence
 * ========================================================================== */
function initLanguageSwitcher() {
    const savedLang = localStorage.getItem("sgi-lang") || "ID";
    applyLanguage(savedLang);

    document.querySelectorAll("[data-lang-btn]").forEach((btn) => {
        // Mark active button
        if (btn.dataset.langBtn === savedLang) {
            btn.classList.add("active");
        } else {
            btn.classList.remove("active");
        }

        btn.addEventListener("click", () => {
            const lang = btn.dataset.langBtn;
            localStorage.setItem("sgi-lang", lang);
            applyLanguage(lang);

            document.querySelectorAll("[data-lang-btn]").forEach((b) => {
                b.classList.toggle("active", b.dataset.langBtn === lang);
            });
        });
    });
}

function applyLanguage(lang) {
    document.querySelectorAll("[data-id]").forEach((el) => {
        el.textContent =
            lang === "ID" ? el.dataset.id : el.dataset.en || el.dataset.id;
    });
}

/* ==========================================================================
 * Mobile Menu
 * ========================================================================== */
function initMobileMenu() {
    const menuBtn = document.getElementById("mobile-menu-btn");
    const closeBtn = document.getElementById("mobile-menu-close");
    const menu = document.getElementById("mobile-menu");

    if (!menuBtn || !menu) return;

    const openMenu = () => {
        menu.classList.add("open");
        document.body.style.overflow = "hidden";
        menuBtn.setAttribute("aria-expanded", "true");
    };

    const closeMenu = () => {
        menu.classList.remove("open");
        document.body.style.overflow = "";
        menuBtn.setAttribute("aria-expanded", "false");
    };

    menuBtn.addEventListener("click", openMenu);
    if (closeBtn) closeBtn.addEventListener("click", closeMenu);

    // Close on backdrop click
    menu.addEventListener("click", (e) => {
        if (e.target === menu) closeMenu();
    });

    // Close on escape key
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeMenu();
    });

    // Close on nav link click
    menu.querySelectorAll(".mobile-nav-link").forEach((link) => {
        link.addEventListener("click", closeMenu);
    });
}

/* ==========================================================================
 * Smooth Scroll — for anchor links
 * ========================================================================== */
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener("click", (e) => {
            const targetId = anchor.getAttribute("href");
            if (targetId === "#") return;

            const target = document.querySelector(targetId);
            if (target) {
                e.preventDefault();
                const navbarHeight =
                    document.getElementById("sgi-navbar")?.offsetHeight || 80;
                const top =
                    target.getBoundingClientRect().top +
                    window.scrollY -
                    navbarHeight -
                    16;
                window.scrollTo({ top, behavior: "smooth" });
            }
        });
    });
}

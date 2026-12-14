// ===================================
// HAMBURGER MENU
// ===================================

const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");

if (hamburger && navLinks) {
    hamburger.addEventListener("click", () => {
        navLinks.classList.toggle("active");
    });
}

// ===================================
// ACTIVE NAVIGATION LINK
// ===================================

const navItems = document.querySelectorAll(".nav-links a");

navItems.forEach((item) => {
    item.addEventListener("click", () => {
        navItems.forEach((link) => {
            link.classList.remove("active");
        });

        item.classList.add("active");

        if (navLinks) {
            navLinks.classList.remove("active");
        }
    });
});

// ===================================
// SCROLL REVEAL ANIMATIONS
// ===================================

const reveals = document.querySelectorAll(
    ".reveal, .reveal-left, .reveal-right"
);

window.addEventListener("scroll", () => {
    reveals.forEach((element) => {
        const windowHeight = window.innerHeight;
        const revealTop = element.getBoundingClientRect().top;

        if (revealTop < windowHeight - 100) {
            element.classList.add("show");
        }
    });
});

// ===================================
// INDU PRINTERS PRELOADER
// ===================================

function initInduPreloader() {
    const preloader = document.getElementById("preloader");
    if (!preloader) return;

    // Skip immediately on normal navigation within the same browser tab
    if (sessionStorage.getItem("preloaderShown")) {
        document.documentElement.classList.remove("preloader-active");
        preloader.remove();
        return;
    }

    document.documentElement.classList.add("preloader-active");

    const progressFill = document.getElementById("loader-progress-fill");
    const percentEl = document.getElementById("loading-percent");
    const startTime = performance.now();
    const minVisibleMs = 900;

    let currentProgress = 0;
    let pageLoaded = document.readyState === "complete";
    let finishStartTime = pageLoaded ? startTime : null;
    let finishStartProgress = 0;
    let completed = false;

    window.addEventListener("load", () => {
        pageLoaded = true;
    }, { once: true });

    function renderProgress(value) {
        const clamped = Math.max(0, Math.min(100, value));
        if (progressFill) {
            progressFill.style.width = `${clamped.toFixed(1)}%`;
        }
        if (percentEl) {
            percentEl.textContent = String(Math.round(clamped));
        }
    }

    function finishPreloader() {
        if (completed) return;
        completed = true;
        renderProgress(100);
        sessionStorage.setItem("preloaderShown", "true");
        document.documentElement.classList.remove("preloader-active");
        preloader.classList.add("hide");

        setTimeout(() => {
            preloader.remove();
        }, 560);
    }

    function tick(now) {
        const elapsed = now - startTime;

        if (!pageLoaded || elapsed < minVisibleMs) {
            // Smooth simulated progress capped at 92% until actual window.load completes
            currentProgress = Math.min(92, 92 * (1 - Math.exp(-elapsed / 650)));
            renderProgress(currentProgress);
            requestAnimationFrame(tick);
            return;
        }

        if (finishStartTime === null) {
            finishStartTime = now;
            finishStartProgress = currentProgress;
        }

        const finishElapsed = now - finishStartTime;
        const finishDuration = 350;
        const t = Math.min(finishElapsed / finishDuration, 1);
        const eased = 1 - Math.pow(1 - t, 2);
        currentProgress = finishStartProgress + (100 - finishStartProgress) * eased;
        renderProgress(currentProgress);

        if (t < 1) {
            requestAnimationFrame(tick);
        } else {
            finishPreloader();
        }
    }

    requestAnimationFrame(tick);
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initInduPreloader);
} else {
    initInduPreloader();
}

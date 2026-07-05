const toggle = document.getElementById("menuToggle");
const links = document.getElementById("menuLinks");

if (toggle && links) {
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("nav-open");
    });

    links.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            document.body.classList.remove("nav-open");
        });
    });
}

document.body.classList.add("js-animate");

window.addEventListener("load", () => {
    document.body.classList.add("page-loaded");
});

const revealTargets = document.querySelectorAll("[data-reveal]");

if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 }
    );

    revealTargets.forEach((target) => revealObserver.observe(target));
} else {
    revealTargets.forEach((target) => target.classList.add("is-visible"));
}

const faqItems = document.querySelectorAll(".faq-item");

faqItems.forEach((item) => {
    const trigger = item.querySelector(".faq-trigger");

    if (!trigger) return;

    trigger.addEventListener("click", () => {
        const isActive = item.classList.contains("active");

        faqItems.forEach((faq) => {
            faq.classList.remove("active");
            const btn = faq.querySelector(".faq-trigger");
            if (btn) {
                btn.setAttribute("aria-expanded", "false");
                const sign = faq.querySelector(".faq-sign");
                if (sign) sign.textContent = "+";
            }
        });

        if (!isActive) {
            item.classList.add("active");
            trigger.setAttribute("aria-expanded", "true");
            const sign = item.querySelector(".faq-sign");
            if (sign) sign.textContent = "-";
        }
    });
});

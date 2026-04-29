document.addEventListener("DOMContentLoaded", () => {
    const header = document.getElementById("mainHeader");
    const container = document.querySelector(".header-container");
    const hero = document.querySelector(".hero");

    window.addEventListener("scroll", () => {
        if (!hero) {
            header.classList.add("show");
            return;
        }

        const scrollY = window.scrollY;
        const trigger = hero.offsetHeight * 0.6;

        const progress = Math.min(scrollY / trigger, 1);

        // aparición
        if (scrollY > trigger * 0.6) {
            header.classList.add("show");
        } else {
            header.classList.remove("show");
        }

        // 💎 transición fluida real
        container.style.background = `rgba(5,10,20, ${0.25 + progress * 0.35})`;
        container.style.backdropFilter = `blur(${15 + progress * 15}px) saturate(140%)`;

        // glow dinámico
        container.style.boxShadow = `
            0 10px 40px rgba(0,0,0,${0.4 + progress * 0.4}),
            inset 0 0 ${10 + progress * 20}px rgba(0,212,255,${0.05 + progress * 0.1})
        `;
    });

    window.dispatchEvent(new Event("scroll"));
});


const toggle = document.getElementById("menuToggle");
const menu = document.getElementById("mobileMenu");

if (toggle && menu) {
    toggle.addEventListener("click", () => {
        menu.classList.toggle("active");
    });
}
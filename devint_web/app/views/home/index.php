<?php require ROOT . "/app/views/partials/hero.php"; ?>
<link rel="stylesheet" href="../public/css/home.css">

<section class="dv-trust">

    <div class="dv-trust-wrap">

        <div class="dv-trust-card dv-card-1">
            <div class="dv-icon dv-i1"></div>
            <h3>18 años de experiencia en IoT</h3>
            <p>Implementación de soluciones en entornos reales con equipos especializados.</p>
        </div>

        <div class="dv-trust-card dv-card-2">
            <div class="dv-icon dv-i2"></div>
            <h3>Decisiones basadas en datos</h3>
            <p>Transformamos datos en tiempo real en acciones estratégicas.</p>
        </div>

        <div class="dv-trust-card dv-card-3">
            <div class="dv-icon dv-i3"></div>
            <h3>Soluciones IoT a medida</h3>
            <p>Arquitecturas adaptadas a cada operación, escalables e integradas.</p>
        </div>

    </div>


</section>
<section class="dv-sectors">

    <h2 class="dv-title">
  Tus datos<br>
  <span>OPTIMIZADOS</span>
</h2>
    </div>

    <div class="dv-sectors-sticky">

        <div class="dv-sectors-track">

            <!-- AGRO -->
           <a href="#" class="dv-sector agro">
            <div class="dv-bg"></div>
            <div class="dv-particles"></div>
            <div class="dv-icon"></div>

            <h3>Agro</h3>
            <p>Controla humedad y riego</p>
            </a>
                    <!-- ENERGÍA -->
            <a href="#" class="dv-sector energia">
                <div class="dv-bg"></div>
                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Energía</h3>
                <p>Optimiza consumo y evita pérdidas</p>
            </a>

            <!-- INDUSTRIA -->
            <a href="#" class="dv-sector industria">
                <div class="dv-bg"></div>
                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Industria</h3>
                <p>Supervisa procesos en tiempo real</p>
            </a>

            <!-- LOGÍSTICA -->
            <a href="#" class="dv-sector logistica">
                <div class="dv-bg"></div>
                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Logística</h3>
                <p>Ubicación y control de flotas</p>
            </a>

            <!-- DOMÓTICA -->
            <a href="#" class="dv-sector domotica">
                <div class="dv-bg"></div>
                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Domótica</h3>
                <p>Automatiza espacios inteligentes</p>
            </a>

        </div>

    </div>

</section>
<script>
const cards = document.querySelectorAll(".dv-trust-card");

const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {

        if (entry.isIntersecting) {
            entry.target.classList.add("show");

            const icon = entry.target.querySelector(".dv-icon");
            if(icon) icon.classList.add("show");

        } else {
            /* 🔥 CLAVE: REVERSIBLE */
            entry.target.classList.remove("show");

            const icon = entry.target.querySelector(".dv-icon");
            if(icon) icon.classList.remove("show");
        }

    });
}, { threshold: 0.35 });

cards.forEach(card => observer.observe(card));

const section = document.querySelector(".dv-sectors");
const track = document.querySelector(".dv-sectors-track");

let isLocked = false;
let scrollX = 0;

function lockScroll() {
    document.body.style.overflow = "hidden";
    isLocked = true;
}

function unlockScroll() {
    document.body.style.overflow = "auto";
    isLocked = false;
}

/* DETECTAR ENTRADA */
window.addEventListener("scroll", () => {

    const rect = section.getBoundingClientRect();

    if(rect.top <= 0 && rect.bottom > window.innerHeight){
        lockScroll();
    }

});

/* CONTROL HORIZONTAL */
window.addEventListener("wheel", (e) => {
    if (window.innerWidth < 768) return;

    if(!isLocked) return;

    e.preventDefault();

    scrollX += e.deltaY;

    const maxScroll = track.scrollWidth - window.innerWidth;

    /* límites */
    if(scrollX <= 0){
        scrollX = 0;
        unlockScroll(); /* 🔥 volver arriba */
        return;
    }

    if(scrollX >= maxScroll){
        scrollX = maxScroll;
        unlockScroll(); /* 🔥 seguir bajando */
        return;
    }

    track.style.transform = `translateX(-${scrollX}px)`;

}, { passive: false });
</script>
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

    <div class="dv-sectors-header">
    <h2 class="dv-title">
        Tus das<br>
        <span>OPTIMIZADOS</span>
    </h2>
</div>
    </div>

    <div class="dv-sectors-sticky">
        <div class="dv-nav">
            <button type="button" class="dv-arrow dv-prev"></button>
            <button type="button" class="dv-arrow dv-next"></button>
        </div>

        <div class="dv-sectors-track">

            <!-- AGRO -->
           <a href="#" class="dv-sector agro">
            <div class="dv-bg" style="background-image: url('../public/assets/images/agro.jpg');"></div>            
            <div class="dv-particles"></div>
            <div class="dv-icon"></div>

            <h3>Agro</h3>
            <p>Controla humedad y riego</p>
            </a>
                    <!-- ENERGÍA -->
            <a href="#" class="dv-sector energia">
                <div class="dv-bg" style="background-image: url('../public/assets/images/energia.jpg');"></div>
                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Energía</h3>
                <p>Optimiza consumo y evita pérdidas</p>
            </a>

                <!-- INDUSTRIA -->
                <a href="#" class="dv-sector industria">
                    <div class="dv-bg" style="background-image: url('../public/assets/images/industria.jpg');"></div>
                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Industria</h3>
                <p>Supervisa procesos en tiempo real</p>
            </a>

            <!-- LOGÍSTICA -->
            <a href="#" class="dv-sector logistica">
                <div class="dv-bg" style="background-image: url('../public/assets/images/logistica.jpg');"></div>
                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Logística</h3>
                <p>Ubicación y control de flotas</p>
            </a>

            <!-- DOMÓTICA -->
            <a href="#" class="dv-sector domotica">
            <div class="dv-bg" style="background-image: url('../public/assets/images/domotica.jpg');"></div>                <div class="dv-particles"></div>
            <div class="dv-icon"></div>
                <h3>Domótica</h3>
                <p>Automatiza espacios inteligentes</p>
            </a>

        </div>

    </div>

</section>

<section class="dv-cases-split">

  <!-- TEXTO -->
  <div class="dv-cases-info">
    <h2 class="dv-title">
        THE RECORDS<br>
        <span>DEVINT</span>
    </h2>

    <p style="margin-top:20px; opacity:0.7; line-height:1.6;">
      Empresas reales ya están optimizando sus operaciones con soluciones IoT.
      Desde agricultura hasta logística, Devint transforma datos en decisiones.
    </p>

    <p style="margin-top:20px; opacity:0.6;">
      Explora cómo funciona en la vida real →
    </p>
  </div>

  <!-- LIBRO -->
  <div class="dv-book">

    <div class="dv-book-container">

      <div class="book">
        <div class="spread">

          <div class="page left" id="leftPage"></div>
          <div class="page right" id="rightPage"></div>

        </div>
      </div>

    </div>

    <!-- NAV -->
    <div class="dv-book-nav">
      <button class="dv-prev-page">‹</button>
      <button class="dv-next-page">›</button>
    </div>

  </div>

</section>
<script>

/* ============================= */
/* ===== TRUST ===== */
/* ============================= */

const dv_trustCards = document.querySelectorAll(".dv-trust-card");

const dv_trustObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {

        const icon = entry.target.querySelector(".dv-icon");

        if (entry.isIntersecting) {
            entry.target.classList.add("show");
            if(icon) icon.classList.add("show");
        } else {
            entry.target.classList.remove("show");
            if(icon) icon.classList.remove("show");
        }

    });
}, { threshold: 0.35 });

dv_trustCards.forEach(card => dv_trustObserver.observe(card));


/* ============================= */
/* ===== CAROUSEL DEVINT ===== */
/* ============================= */

const dv_track = document.querySelector(".dv-sectors-track");
const dv_cards = document.querySelectorAll(".dv-sector");

const dv_btnNext = document.querySelector(".dv-next");
const dv_btnPrev = document.querySelector(".dv-prev");

let dv_currentIndex = Math.floor(dv_cards.length / 2);


/* ===== UPDATE ===== */
function dv_updateCarousel() {

    dv_cards.forEach((card, i) => {

        let dv_offset = i - dv_currentIndex;
        const dv_total = dv_cards.length;

        /* LOOP CIRCULAR */
        if (dv_offset > dv_total / 2) dv_offset -= dv_total;
        if (dv_offset < -dv_total / 2) dv_offset += dv_total;

        /* OCULTAR EXCESO */
        if (Math.abs(dv_offset) > 2) {
            card.style.opacity = 0;
            card.style.pointerEvents = "none";
            return;
        }

        card.style.pointerEvents = "auto";

        /* POSICIÓN */
        const dv_x = dv_offset * 240;
        const dv_z = -Math.abs(dv_offset) * 200;
        const dv_scale = 1 - Math.abs(dv_offset) * 0.2;
        const dv_rotate = dv_offset * -15;

        card.style.transform = `
            translateX(${dv_x}px)
            translateZ(${dv_z}px)
            rotateY(${dv_rotate}deg)
            scale(${dv_scale})
        `;

        card.style.opacity = 1;
        card.style.zIndex = 100 - Math.abs(dv_offset);

        /* ACTIVA + COLOR */
        if (dv_offset === 0) {
            card.classList.add("active");

            const dv_color = getComputedStyle(card)
                .getPropertyValue("--color")
                .trim();

            dv_track.style.setProperty("--active-color", dv_color);

        } else {
            card.classList.remove("active");
        }

    });
}


/* ===== BOTONES ===== */
dv_btnNext?.addEventListener("click", (e) => {
    e.preventDefault();
    dv_currentIndex = (dv_currentIndex + 1) % dv_cards.length;
    dv_updateCarousel();
});

dv_btnPrev?.addEventListener("click", (e) => {
    e.preventDefault();
    dv_currentIndex = (dv_currentIndex - 1 + dv_cards.length) % dv_cards.length;
    dv_updateCarousel();
});


/* ===== INIT ===== */
dv_updateCarousel();

/* ============================= */
const spreads = [

  [
    {
      type: "text",
      title: "Agro inteligente",
      context: "Sector agrícola",
      problem: "Uso excesivo de agua y pérdida de cultivos.",
      solution: "Sensores + riego automatizado",
      result: "+35% eficiencia hídrica"
    },
    {
      type: "image",
      src: "../public/assets/images/agro.jpg"
    }
  ],

  [
    {
      type: "image",
      src: "../public/assets/images/energia.jpg"
    },
    {
      type: "text",
      title: "Energía",
      context: "Sector energético",
      problem: "Consumo descontrolado",
      solution: "Monitoreo en tiempo real",
      result: "-28% costos"
    }
  ],

  [
    {
      type: "text",
      title: "Logística",
      context: "Sector transporte",
      problem: "Pérdida de trazabilidad",
      solution: "Tracking IoT",
      result: "+40% eficiencia"
    },
    {
      type: "image",
      src: "../public/assets/images/logistica.jpg"
    }
  ]

];

let currentSpread = 0;

const left = document.getElementById("leftPage");
const right = document.getElementById("rightPage");

function render(page) {

  if (page.type === "image") {
    return `
      <div class="dv-page-image">
        <img src="${page.src}">
      </div>
    `;
  }

  return `
    <div class="dv-page-text">

      <span style="
        color:#00d4ff;
        font-size:0.85rem;
        opacity:0.7;
        margin-bottom:6px;
        display:block;
      ">
        ${page.context}
      </span>

      <h2 style="
        font-size:1.8rem;
        margin-bottom:12px;
        line-height:1.2;
      ">
        ${page.title}
      </h2>

      <h2 style="
        font-size:1rem;
        font-weight:500;
        line-height:1.6;
        opacity:0.85;
        margin-bottom:8px;
      ">
        <strong>Problema:</strong><br>${page.problem}
      </h2>

      <h2 style="
        font-size:1rem;
        font-weight:500;
        line-height:1.6;
        opacity:0.85;
        margin-bottom:8px;
      ">
        <strong>Solución:</strong><br>${page.solution}
      </h2>

      <h2 style="
        font-size:1.05rem;
        font-weight:600;
        color:#00ff9c;
        margin-top:10px;
      ">
        ${page.result}
      </h2>

    </div>
  `;
}

function updateSpread() {
  const spread = spreads[currentSpread];
  left.innerHTML = render(spread[0]);
  right.innerHTML = render(spread[1]);
}

updateSpread();

/* NEXT */
document.addEventListener("DOMContentLoaded", () => {

  let currentSpread = 0;

  const left = document.getElementById("leftPage");
  const right = document.getElementById("rightPage");

  function updateSpread() {
    const spread = spreads[currentSpread];

    left.innerHTML = render(spread[0]);
    right.innerHTML = render(spread[1]);
  }

  updateSpread();

  /* NEXT */
  document.querySelector(".dv-next-page").onclick = () => {
    if (currentSpread < spreads.length - 1) {

      right.classList.add("flip");

      setTimeout(() => {
        currentSpread++;
        updateSpread();
        right.classList.remove("flip");
      }, 1200);
    }
  };

  /* PREV */
  document.querySelector(".dv-prev-page").onclick = () => {
    if (currentSpread > 0) {

      right.classList.add("flip");

      setTimeout(() => {
        currentSpread--;
        updateSpread();
        right.classList.remove("flip");
      }, 1200);
    }
  };

});
</script>
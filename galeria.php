<!DOCTYPE html>
<html lang="es">

<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
  <?php include 'includes/head' ?>
  <style>
    /* === TABS DE GALERÍA === */
    .gallery-tabs {
      display: flex;
      justify-content: center;
      gap: 2rem;
      position: relative;
    }

    .gallery-tabs button {
      position: relative;
      background: none;
      border: none;
      color: white;
      font-size: 1.3rem;
      padding: 0.2rem 2rem;
      border-radius: 50px;
      cursor: pointer;
      z-index: 2;
      transition: background 0.3s, transform 0.2s, color 0.3s;
    }

    .gallery-tabs button:hover {
      color: var(--blue);
    }

    .gallery-tabs button.active {
      color: #fff;
    }

    .gallery-tabs button.active:hover {
      color: #fff;
    }

    .gallery-tabs .active-bg {
      position: absolute;
      top: 0;
      left: 0;
      height: 100%;
      border-radius: 50px;
      background: var(--blue);
      transition: all 0.3s ease;
      z-index: 1;
    }

    /* === GALERÍA === */
    .gallery-wrapper {
      position: relative;
      overflow: hidden;
    }

    .gallery-carousel {
      display: flex;
      overflow-x: hidden;
      scroll-behavior: smooth;
    }

    .gallery-section {
      display: none;
      padding: 1rem;
    }

    .gallery-section.active {
      display: block;
    }

    /* === GRID DE IMÁGENES === */
    /* === GRID DE IMÁGENES TIPO MASONRY === */
    .gallery-grid {
      column-count: 3;          /* número de columnas */
      column-gap: 1rem;         /* separación horizontal uniforme */
    }

    .gallery-grid div {
      break-inside: avoid;      /* evita que una imagen se parta entre columnas */
      margin-bottom: 1rem;      /* separación vertical uniforme */
    }

    .gallery-grid img {
      width: 100%;
      display: block;
      border-radius: 10px;
      transition: transform 0.3s ease;
      cursor: pointer;
    }


    .gallery-grid img:hover {
      transform: scale(1.05);
    }

    .gslide-media>img {
      max-height: calc(100vh - 156px) !important
    }

    .gdesc-inner {
      font-size: 1.2rem !important;
      text-align: center !important;
    }

    .glightbox-container .ginner-container.desc-bottom {
      padding: 5rem !important;
    }

    .glightbox-clean .gslide-description {
      background-color: transparent !important;
    }

    .glightbox-clean .gslide-title {
      font-family: montserrat !important;
      margin: 0 !important;
      color: white !important
    }
  </style>
</head>

<body>
  <?php
  $current_page = basename($_SERVER['PHP_SELF']);
  include 'includes/header';
?>

  <main>
    <div class="container ">

      <!-- Barra de categorías -->
      <div class="gallery-tabs text-center mb-4">
        <button data-target="mapes" class="active">Mapes</button>
        <button data-target="dibuixos">Dibuixos</button>
        <button data-target="trens">Trens</button>
        <button data-target="renders">Renders</button>
        <button data-target="seat">SEAT 75</button>
        <button data-target="edificis">Edificis</button>
      </div>

      <!-- Carrusel -->
      <div class="gallery-wrapper">
        <div class="gallery-carousel">
          <section class="gallery-section active" id="mapes">
            <div class="gallery-grid">
              <div><a href="images/mapes/mapa-metro.png" class="glightbox" data-gallery="gallery1"
                  data-title="Plànol de la xarxa de metro i tram de Barcelona, inspirat en el plànol del Metro de Santiago de Chile">
                  <img src="images/mapes/mapa-metro.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/mapes/rodaliesifuesebueno.png" class="glightbox" data-gallery="gallery1"
                  data-title="Una broma sobre l'R4 de Rodalies on la linia passa exactament als llocs que mes m'interessen anar">
                  <img src="images/mapes/rodaliesifuesebueno.png" class="img-fluid" alt="Mapa 2"></a></div>
              <div><a href="images/mapes/barnatram.png" class="glightbox" data-gallery="gallery1"
                  data-title="Plànol fictici sobre una xarxa de Tram entre les principals ciutats de l'àrea metropolitana">
                  <img src="images/mapes/barnatram.png" class="img-fluid" alt="Mapa 3"></a></div>
              <div><a href="images/mapes/metrobarna_pixelart.png" class="glightbox" data-gallery="gallery1"
                  data-title="Plànol del metro de Barcelona al estil de pixel art">
                  <img src="images/mapes/metrobarna_pixelart.png" class="img-fluid" alt="Mapa 4"></a></div>
              <div><a href="images/mapes/metrobarna_pixelart_2030.png" class="glightbox" data-gallery="gallery1"
                  data-title="Plànol del metro de Barcelona al estil de pixel art versió 2030">
                  <img src="images/mapes/metrobarna_pixelart_2030.png" class="img-fluid" alt="Mapa 5"></a></div>
              <div><a href="images/mapes/rodalies.png" class="glightbox" data-gallery="gallery1"
                  data-title="Plànol fictici sobre tota la xarxa de Rodalies, Regionals y Alta Velocitat de Catalunya">
                  <img src="images/mapes/rodalies.png" class="img-fluid" alt="Mapa 6"></a></div>
              <div><a href="images/mapes/tramvalles.png" class="glightbox" data-gallery="gallery1"
                  data-title="Plànol fictici sobre un hipotètic &quot;TramVallès&quot; unint, de moment, les ciutats del Vallès Occidental">
                  <img src="images/mapes/tramvalles.png" class="img-fluid" alt="Mapa 7"></a></div>
              <div><a href="images/mapes/metrovalles_plano.png" class="glightbox" data-gallery="gallery1"
                  data-title="Variant d'un hipotètic sistema de metro circular al estil del &quot;Metrosur&quot; de Madrid que uneix les principals ciutats del Vallès">
                  <img src="images/mapes/metrovalles_plano.png" class="img-fluid" alt="Mapa 8"></a></div>
              <div><a href="images/mapes/nuevorodalies.png" class="glightbox" data-gallery="gallery1" data-title="-">
                  <img src="images/mapes/nuevorodalies.png" class="img-fluid" alt="Mapa 9"></a></div>
            </div>
          </section>

          <section class="gallery-section" id="dibuixos">
            <div class="gallery-grid">
              <div><a href="images/dibuixos/catalunyasobrerails.png" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/catalunyasobrerails.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/cumplebeck2024-4k.png" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/cumplebeck2024-4k.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/valorantgameboy2k.png" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/valorantgameboy2k.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/valorantgameboycloseup.png" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/valorantgameboycloseup.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/gelatolacruscapixelart4k.png" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/gelatolacruscapixelart4k.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/omencaramelldansen.gif" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/omencaramelldansen.gif" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/chambercuaso.png" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/chambercuaso.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/dwarftamagotchi.png" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/dwarftamagotchi.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/dwarftamagotchizoom.png" class="glightbox" data-gallery="gallery1"
                  data-title=" ">
                  <img src="images/dibuixos/dwarftamagotchizoom.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/homerlavadora.png" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/homerlavadora.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/cactusstudy.jpg" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/cactusstudy.jpg" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/meowdy.png" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/meowdy.png" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/necodei.jpg" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/necodei.jpg" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/rei.jpg" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/rei.jpg" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/snale.jpg" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/snale.jpg" class="img-fluid" alt="Mapa 1"></a></div>
              <div><a href="images/dibuixos/pachimaru.jpg" class="glightbox" data-gallery="gallery1" data-title=" ">
                  <img src="images/dibuixos/pachimaru.jpg" class="img-fluid" alt="Mapa 1"></a></div>
            </div>
          </section>

          <section class="gallery-section" id="trens">
            <div class="gallery-grid">
              <div><a href="images/trens/450.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="UT450-002M estacionat a Barcelona Sants"><img
                    src="images/trens/450.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/s109.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="IRYO s109 estacionat a Barcelona Sants"><img
                    src="images/trens/s109.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/s103.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="AVE s103 estacionat a Barcelona Sants, despres de fer el servei Madrid - Barcelona"><img
                    src="images/trens/s103.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/civia_atocha.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="Civia direcció Parla recollint passatgers a Atocha"><img
                    src="images/trens/civia_atocha.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/594.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="UT594 estacionat a l'estació de Santiago de Compostela"><img
                    src="images/trens/594.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/s121.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="Avant s121 a l'estació de A Coruña a punt de fer el servei A Coruña - Ourense"><img
                    src="images/trens/s121.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/peniche.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="Rèplica restaurada del mític tranvía &quot;Peniche&quot; de Vigo "><img
                    src="images/trens/peniche.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/112-109.jpg" class="glightbox" data-gallery="gallery1"
                  data-title="Trens de la sèrie 112 AVLO i 109 IRYO embarcant passtagers a Madrid Atocha"><img
                    src="images/trens/112-109.jpg" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/447.png" class="glightbox" data-gallery="gallery1"
                  data-title="UT447-219M direcció Manresa recollint passatgers a l'estació de Barberà del Vallès"><img
                    src="images/trens/447.png" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/cotxeres.png" class="glightbox" data-gallery="gallery1"
                  data-title="Alguns 470, 447, 448 i 449 estacionats a les cotxeres de Sant Andreu">
                  <img src="images/trens/cotxeres.png" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/trens/tram.png" class="glightbox" data-gallery="gallery1"
                  data-title="Tram de la serie 221 passant davant del Mercat dels Encants de Barcelona">
                  <img src="images/trens/tram.png" class="img-fluid" alt="Mapa 1"></a>
              </div>
            </div>
          </section>

          <section class="gallery-section" id="seat">
            <h3 class="text-center">Exposició de cotxes històrics pel 75è aniversari de SEAT</h3 class="text-center">
            <div class="gallery-grid mt-5">
              <div><a href="images/seat/600.webp" class="glightbox" data-gallery="gallery1"
                  data-title="Seat 600"><img
                    src="images/seat/600.webp" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/seat/800.webp" class="glightbox" data-gallery="gallery1"
                  data-title="Seat 800"><img
                    src="images/seat/800.webp" class="img-fluid" alt="Mapa 1"></a>
              </div>
              <div><a href="images/seat/124.webp" class="glightbox" data-gallery="gallery1"
                  data-title="Seat 124. Edició especial 1 milió"><img
                    src="images/seat/124.webp" class="img-fluid" alt="Mapa 1"></a>
              </div>
            </div>
          </section>
        </div>
      </div>

    </div>
  </main>

  <?php include 'includes/footer' ?>

</body>

<!-- GLightbox JS -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
  const tabs = document.querySelectorAll('.gallery-tabs button');
  const sections = document.querySelectorAll('.gallery-section');
  const tabsContainer = document.querySelector('.gallery-tabs');

  // Crear la caja azul flotante
  const activeBg = document.createElement('div');
  activeBg.classList.add('active-bg');
  tabsContainer.appendChild(activeBg);

  // 🔹 Función genérica para mover la caja
  function moveActiveBg(button) {
    const rect = button.getBoundingClientRect();
    const containerRect = tabsContainer.getBoundingClientRect();

    activeBg.style.width = rect.width + 'px';
    activeBg.style.transform = `translateX(${rect.left - containerRect.left}px)`;
  }

  // ✅ Colocar la caja en el primer botón SIN animación
  const firstTab = document.querySelector('.gallery-tabs button.active');
  moveActiveBg(firstTab);
  activeBg.style.transition = 'none';

  // 🔹 Después de un pequeño delay, activamos la transición
  setTimeout(() => {
    activeBg.style.transition = 'all 0.3s ease-in-out';
  }, 50);

  // ✅ Escuchar clicks y mover la caja + el carrusel
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      // Activar la sección correspondiente
      const targetId = tab.dataset.target;
      sections.forEach(section => {
        section.classList.remove('active');
        if (section.id === targetId) section.classList.add('active');
      });

      // Reposicionar caja activa
      moveActiveBg(tab);
    });
  });

  // ✅ Reposicionar al redimensionar
  window.addEventListener('resize', () => {
    const activeTab = document.querySelector('.gallery-tabs button.active');
    if (activeTab) moveActiveBg(activeTab);
  });
</script>

<script>
  const lightbox = GLightbox({
    touchNavigation: true,
    loop: true,
    zoomable: true // usamos el zoom interno de GLightbox
  });

  lightbox.on("slide_changed", ({ slide }) => {
    const img = slide.slideNode.querySelector("img");
    if (!img) return;

    let zoomEnabled = false;
    let scale = 1;
    let isDragging = false;
    let startX, startY, translateX = 0, translateY = 0;

    img.style.transition = "transform 0.1s ease";

    // ✅ Al hacer clic en la imagen → activa/desactiva modo rueda/pan
    img.addEventListener("click", () => {
      zoomEnabled = !zoomEnabled;

      if (!zoomEnabled) {
        scale = 1;
        translateX = 0;
        translateY = 0;
        img.style.transform = "scale(1) translate(0, 0)";
      }
    });

    // ✅ Zoom con la rueda (solo si zoomEnabled está activo)
    img.addEventListener("wheel", (e) => {
      if (!zoomEnabled) return;
      e.preventDefault();
      scale += e.deltaY * -0.001;
      scale = Math.min(Math.max(1, scale), 5);
      img.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
    });

    // ✅ Pan solo si hay zoom
    img.addEventListener("mousedown", (e) => {
      if (!zoomEnabled || scale <= 1) return;
      isDragging = true;
      startX = e.clientX - translateX;
      startY = e.clientY - translateY;
      img.style.cursor = "grabbing";
    });

    document.addEventListener("mousemove", (e) => {
      if (!isDragging) return;
      translateX = e.clientX - startX;
      translateY = e.clientY - startY;
      img.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
    });

    document.addEventListener("mouseup", () => {
      if (isDragging) {
        isDragging = false;
        img.style.cursor = "grab";
      }
    });
  });
</script>

</html>
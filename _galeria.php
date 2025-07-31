<!DOCTYPE html>
<html lang="es">
<head>
  <?php include 'includes/head' ?>
  <style>
    body {
      background: #0d1a2d;
      color: white;
    }
  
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
    .gallery-grid {
      column-count: 3;
      column-gap: 1rem;
    }
  
    .gallery-grid img {
      width: 100%;
      margin-bottom: 1rem;
      border-radius: 10px;
      display: block;
      break-inside: avoid;
      transition: transform 0.3s ease;
      cursor: pointer;
    }
  
    .gallery-grid img:hover {
      transform: scale(1.05);
    }
  
    /* === VISOR (LIGHTBOX) === */
    .image-viewer {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.9);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
      padding: 2rem; /* 🔹 margen interno */
      box-sizing: border-box;
    }
  
    .image-viewer img {
      max-width: 90%;
      max-height: 80%;
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }
  
    .image-viewer .close-btn {
      position: absolute;
      top: 20px;
      right: 30px;
      font-size: 2rem;
      color: white;
      cursor: pointer;
      background: none;
      border: none;
    }
  
    .viewer-content {
      max-width: 90%;
      max-height: 90%;
      text-align: center;
    }
  
    .viewer-content img {
      max-width: 100%;
      max-height: 80vh; /* 🔹 limitar altura al 80% de la pantalla */
      border-radius: 8px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.5);
    }
  
    .viewer-content p {
      margin-top: 1rem;
      color: white;
      font-size: 1.2rem;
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
      <button data-target="renders">Renders</button>
      <button data-target="seat">SEAT 75</button>
      <button data-target="seat">Edificis</button>
      <button data-target="seat">Trens</button>
    </div>

    <!-- Carrusel -->
    <div class="gallery-wrapper">
      <div class="gallery-carousel">

        <section class="gallery-section active" id="mapes">
          <div class="gallery-grid">
            <img src="images/mapes/mapa-metro.png" data-caption="Plànol de la xarxa de metro i tram de Barcelona, inspirat en el plànol del Metro de Santiago de Chile" alt="Mapa 1">
            <img src="images/mapes/rodaliesifuesebueno.png" data-caption="Una broma sobre l'R4 de Rodalies on la linia passa exactament als llocs que mes m'interessen anar" alt="Mapa 2">
            <img src="images/mapes/barnatram.png" data-caption="Plànol fictici sobre una xarxa de Tram entre les principals ciutats de l'àrea metropolitana" alt="Mapa 3">
            <img src="images/mapes/metrobarna_pixelart.png" data-caption="Plànol del metro de Barcelona al estil de pixel art" alt="Mapa 4">
            <img src="images/mapes/metrobarna_pixelart_2030.png" data-caption="Plànol del metro de Barcelona al estil de pixel art versió 2030" alt="Mapa 5">
            <img src="images/mapes/rodalies.png" data-caption="Plànol fictici sobre tota la xarxa de Rodalies, Regionals y Alta Velocitat de Catalunya" alt="Mapa 6">
            <img src="images/mapes/tramvalles.png" data-caption="Plànol fictici sobre un hipotètic &quot;TramVallès&quot; unint, de moment, les ciutats del Vallès Occidental" alt="Mapa 7">
            <img src="images/mapes/metrovalles_plano.png" data-caption="Variant d'un hipotètic sistema de metro circular al estil del &quot;Metrosur&quot; de Madrid que uneix les principals ciutats del Vallès" alt="Mapa 8">
            <img src="images/mapes/nuevorodalies.png" data-caption="" alt="Mapa 9">
          </div>
        </section>

        <section class="gallery-section" id="dibuixos">
          <div class="gallery-grid">
            <img src="images/dibuixos/catalunyasobrerails.png" alt="Captura 1">
            <img src="images/dibuixos/cumplebeck2024-4k.png" data-caption="Dibuix per al meu amic Beck" alt="Captura 2">
            <img src="images/dibuixos/valorantgameboy2k.png" alt="Captura 2">
            <img src="images/dibuixos/valorantgameboycloseup.png" alt="Captura 2">
            <img src="images/dibuixos/gelatolacruscapixelart4k.png" alt="Captura 2">
            <img src="images/dibuixos/omencaramelldansen.gif" alt="Captura 2">
            <img src="images/dibuixos/chambercuaso.png" alt="Captura 2">
            <img src="images/dibuixos/dwarftamagotchi.png" alt="Captura 3">
            <img src="images/dibuixos/dwarftamagotchizoom.png" alt="Captura 4">
            <img src="images/dibuixos/homerlavadora.png" data-caption="Fan art de Homer Simpson a l'episodi T12E15 &quot;I'm a washing machine, do what I say. heh heh heh&quot;" alt="Captura 5">
            <img src="images/dibuixos/cactusstudy.jpg" alt="Captura 6">
            <img src="images/dibuixos/meowdy.png" alt="Captura 7">
            <img src="images/dibuixos/necodei.jpg" alt="Captura 8">
            <img src="images/dibuixos/rei.jpg" alt="Captura 9">
            <img src="images/dibuixos/snale.jpg" alt="Captura 10">
            <img src="images/dibuixos/pachimaru.jpg" alt="Captura 10">
          </div>
        </section>

        <section class="gallery-section" id="renders">
          <div class="gallery-grid">
            <img src="images/photo1.jpg" alt="Foto 1">
            <img src="images/photo2.jpg" alt="Foto 2">
            <img src="images/photo3.jpg" alt="Foto 3">
          </div>
        </section>

        <section class="gallery-section" id="seat">
          <div class="gallery-grid">
            <img src="images/photo1.jpg" alt="Foto 1">
            <img src="images/photo2.jpg" alt="Foto 2">
            <img src="images/photo3.jpg" alt="Foto 3">
          </div>
        </section>

        <section class="gallery-section" id="edificis">
          <div class="gallery-grid">
            <img src="images/photo1.jpg" alt="Foto 1">
            <img src="images/photo2.jpg" alt="Foto 2">
            <img src="images/photo3.jpg" alt="Foto 3">
          </div>
        </section>

        <section class="gallery-section" id="trens">
          <div class="gallery-grid">
            <img src="images/photo1.jpg" alt="Foto 1">
            <img src="images/photo2.jpg" alt="Foto 2">
            <img src="images/photo3.jpg" alt="Foto 3">
          </div>
        </section>
      </div>
    </div>

  </div>
</main>

<?php include 'includes/footer' ?>

<div class="image-viewer" id="imageViewer">
  <button class="close-btn" id="closeViewer">&times;</button>
  <div class="viewer-content">
    <img id="viewerImg" src="" alt="Imagen">
    <p id="viewerCaption"></p>
  </div>
</div>


</body>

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
  const viewer = document.getElementById("imageViewer");
  const viewerImg = document.getElementById("viewerImg");
  const viewerCaption = document.getElementById("viewerCaption");
  const closeViewer = document.getElementById("closeViewer");

  // Abrir visor con imagen y texto
  document.querySelectorAll(".gallery-grid img").forEach(img => {
    img.addEventListener("click", () => {
      viewerImg.src = img.src;
      viewerCaption.textContent = img.dataset.caption || img.alt;
      viewer.style.display = "flex";
    });
  });

  // Cerrar con botón
  closeViewer.addEventListener("click", () => {
    viewer.style.display = "none";
  });

  // Cerrar clic fuera
  viewer.addEventListener("click", (e) => {
    if (e.target === viewer) viewer.style.display = "none";
  });

  // Cerrar con tecla Esc
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && viewer.style.display === "flex") {
      viewer.style.display = "none";
    }
  });
</script>
</html>

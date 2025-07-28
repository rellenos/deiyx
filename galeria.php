<!DOCTYPE html>
<html lang="es">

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
    padding: 0.5rem 1rem;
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

  /* Fondo flotante para el tab activo */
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
    min-width: 100%;
    padding: 1rem;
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
  }
</style>

<body>
<?php
  $current_page = basename($_SERVER['PHP_SELF']);
  include 'includes/header';
?>

<main>
  <div class="container py-4">

    <!-- Barra de categorías -->
    <div class="gallery-tabs text-center mb-4">
      <button data-target="mapes" class="active">Mapes</button>
      <button data-target="ilustracions">Ilustracions</button>
      <button data-target="renders">Renders</button>
    </div>

    <!-- Carrusel -->
    <div class="gallery-wrapper">
      <div class="gallery-carousel">

        <section class="gallery-section" id="mapes">
          <div class="gallery-grid">
            <img src="images/mapes/mapa-metro.png" alt="Mapa 1">
            <img src="images/mapes/barnatram.png" alt="Mapa 2">
            <img src="images/mapes/metrobarna_pixelart.png" alt="Mapa 3">
            <img src="images/mapes/rodalies.png" alt="Mapa 4">
            <img src="images/mapes/rodaliesifuesebueno.png" alt="Mapa 5">
            <img src="images/mapes/tramvalles.png" alt="Mapa 6">
          </div>
        </section>

        <section class="gallery-section" id="ilustracions">
          <div class="gallery-grid">
            <img src="images/game1.jpg" alt="Captura 1">
            <img src="images/game2.jpg" alt="Captura 2">
            <img src="images/game3.jpg" alt="Captura 3">
          </div>
        </section>

        <section class="gallery-section" id="renders">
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
</body>

<script>
  const carousel = document.querySelector('.gallery-carousel');
  const tabs = document.querySelectorAll('.gallery-tabs button');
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
      moveActiveBg(tab);

      // 🔹 Mover el carrusel a la galería correspondiente
      const target = document.getElementById(tab.dataset.target);
      carousel.scrollTo({
        left: target.offsetLeft,
        behavior: 'smooth'
      });
    });
  });

  // ✅ Reposicionar al redimensionar
  window.addEventListener('resize', () => {
    const activeTab = document.querySelector('.gallery-tabs button.active');
    if (activeTab) moveActiveBg(activeTab);
  });
</script>

</html>

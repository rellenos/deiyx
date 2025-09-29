<!DOCTYPE html>
<html lang="es">
<head>
  <?php include 'includes/head' ?>
</head>
<body>
  <?php
    $current_page = basename($_SERVER['PHP_SELF']);
    include 'includes/header';
  ?>

  <main>
    <div class="row g-4">
    <!-- Proyecto -->
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <img src="images/projectes/zupanel.webp" class="card-img-top" alt="App 1">
        <div class="card-body">
          <h5 class="card-title">ZuPanel</h5>
          <p class="card-text">Aplicación web para gestionar clientes y facturas de forma sencilla.</p>
          <div class="mb-2">
            <span class="badge" style="background-color: #777BB4; color: #fff;">PHP</span>
            <span class="badge" style="background-color: #4479A1; color: #fff;">MySQL</span>
            <span class="badge" style="background-color: #7952B3; color: #fff;">Bootstrap</span>
          </div>
          <a href="https://zupanel.com/" target="_blank" class="btn btn-outline-primary btn-sm">Ver más</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <img src="images/projectes/globalchip.webp" class="card-img-top" alt="App 1">
        <div class="card-body">
          <h5 class="card-title">Globalchip</h5>
          <p class="card-text">Landing de la baliza V16 del fabricante Globalchip.</p>
          <div class="mb-2">
            <span class="badge" style="background-color: #61DAFB; color: #000;">React</span>
            <span class="badge" style="background-color: #000000; color: #fff;">Next.js</span>
            <span class="badge" style="background-color: #06B6D4; color: #fff;">Tailwind</span>
          </div>
          <a href="https://v16.globalchip.es/" target="_blank" class="btn btn-outline-primary btn-sm">Ver más</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <img src="images/projectes/domaut.png" class="card-img-top" alt="App 1">
        <div class="card-body">
          <h5 class="card-title">Domaut</h5>
          <p class="card-text">Pagina web de venta al por mayor. Con gestión de inventario y formularios.</p>
          <div class="mb-2">
            <span class="badge" style="background-color: #E34F26; color: #fff;">HTML</span>
            <span class="badge" style="background-color: #777BB4; color: #fff;">PHP</span>
            <span class="badge" style="background-color: #7952B3; color: #fff;">Bootstrap</span>
          </div>
          <a href="https://domaut.com/" target="_blank" class="btn btn-outline-primary btn-sm">Ver más</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <img src="images/projectes/rulepanel.jpg" class="card-img-top" alt="App 1">
        <div class="card-body">
          <h5 class="card-title">RulePanel</h5>
          <p class="card-text">Aplicacion movil crear paneles personalizados de la ruleta de la suerte.</p>
          <div class="mb-2">
            <span class="badge" style="background-color: #61DAFB; color: #000;">React</span>
            <span class="badge" style="background-color: #000000; color: #fff;">Next.js</span>
            <span class="badge" style="background-color: #4630EB ; color: #fff;">EXPO</span>
          </div>
          <a href="https://domaut.com/" target="_blank" class="btn btn-outline-primary btn-sm">Ver más</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm border-0">
        <img src="images/projectes/barberapp.jpg" class="card-img-top" alt="App 1">
        <div class="card-body">
          <h5 class="card-title">Barber-app</h5>
          <p class="card-text">Aplicacion movil para los ciudadanos de Barberà para reportar incencias, conocer noticias y ponerse en contacto con la administracion.</p>
          <div class="mb-2">
            <span class="badge" style="background-color: #61DAFB; color: #000;">React</span>
            <span class="badge" style="background-color: #000000; color: #fff;">Next.js</span>
            <span class="badge" style="background-color: #4630EB ; color: #fff;">EXPO</span>
          </div>
          <a href="https://domaut.com/" target="_blank" class="btn btn-outline-primary btn-sm">Ver más</a>
        </div>
      </div>
    </div>
  </main>

  <?php include 'includes/footer' ?>
</body>
</html>

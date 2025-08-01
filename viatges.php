<!DOCTYPE html>
<html lang="es">
<?php include 'includes/head' ?>
<style>
  .main-timeline {
    position: relative;
  }

  .main-timeline::after {
    content: "";
    position: absolute;
    width: 6px;
    background-color: #939597;
    top: 0;
    bottom: 0;
    left: 50%;
    margin-left: -3px;
  }

  .timeline {
    position: relative;
    background-color: inherit;
    width: 50%;
  }

  .timeline::after {
    content: "";
    position: absolute;
    width: 25px;
    height: 25px;
    right: -13px;
    background-color: #939597;
    border: 5px solid #f5df4d;
    top: 15px;
    border-radius: 50%;
    z-index: 1;
  }

  .left {
    padding: 0px 40px 20px 0px;
    left: 0;
  }

  .right {
    padding: 0px 0px 20px 40px;
    left: 50%;
  }

  .left::before {
    content: " ";
    position: absolute;
    top: 18px;
    z-index: 1;
    right: 30px;
    border: medium solid white;
    border-width: 10px 0 10px 10px;
    border-color: transparent transparent transparent white;
  }

  .right::before {
    content: " ";
    position: absolute;
    top: 18px;
    z-index: 1;
    left: 30px;
    border: medium solid white;
    border-width: 10px 10px 10px 0;
    border-color: transparent white transparent transparent;
  }

  .right::after {
    left: -12px;
  }

  .timeline-year {
    align-content: center;
    position: relative;
    left: 50%;
    transform: translateX(-50%);
    text-align: center;
    font-weight: bold;
    background: #f5df4d;
    color: #000;
    display: inline-block;
    width: 3rem;
    height: 3rem;
    border-radius: 50%;
    margin: 30px auto 30px;
    z-index: 1;
  }  

  .timeline-center {
    position: relative;
    width: 50%;
    left: 50%;
    transform: translateX(-50%);
    z-index: 2;
  }

  @media screen and (max-width: 600px) {
    .main-timeline::after {
      left: 31px;
    }

    .timeline {
      width: 100%;
      padding-left: 70px;
      padding-right: 25px;
    }

    .timeline::before {
      left: 60px;
      border: medium solid white;
      border-width: 10px 10px 10px 0;
      border-color: transparent white transparent transparent;
    }

    .timeline-year {
        left: 7px;  
        transform: none;
        margin-left: 0;
    }

    .left::after,
    .right::after {
      left: 18px;
    }

    .left::before {
      right: auto;
    }

    .right {
      left: 0%;
    }

    .timeline-center {
      width: 100%;
      left: 0;
      transform: none;
    }

    .timeline-center::after {
      left: 31px;
      transform: none;
    }

  }
</style>
<body>
    <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        include 'includes/header';
    ?>
    <main>
      <div class="container py-5">
        <div class="main-timeline">
          <div class="card mb-5 z-3">
            <img src="images/mapa.jpg" class="card-img-top" alt="Mapa de viajes"/>
            <div class="card-body">
              <p class="card-text">
                  En la meva curta vida no he viatjat molt, i quasi tots els viatges els he fet dins de Catalunya.
                  De vegades alguna escapada a la resta de l'estat i un parell d'ocasions a la frontera francesa. <br>
                  Aquest és un mapa que em sembla divertit de fer. He marcat les rutes i llocs on he trepitjat a peu,
                  cotxe o ferrocarril. Simula el "fog war" típic dels videojocs en el que el mapa es va desbloquejant a mesura que hi avances.
              </p>
            </div>
          </div> 

          <div id="timeline-container"></div>
        </div>
      </div>
    </main>

<script>
fetch('json/viatges.json')
  .then(res => res.json())
  .then(data => {
    const container = document.getElementById('timeline-container');
    let lado = 'left';
    let currentYear = null;

    // Ordenar por año descendente
    data.sort((a, b) => b.year - a.year);

    data.forEach(viaje => {
      if (viaje.year !== currentYear) {
        container.insertAdjacentHTML('beforeend', `<div class="timeline-year">${viaje.year}</div>`);
        currentYear = viaje.year;
      }

      let imagesHTML = '';
      if (viaje.images && viaje.images.length > 0) {
        imagesHTML = '<div class="row">' +
          viaje.images.map(img => `
            <div class="col-4 mb-2">
              <img src="${img}" class="img-fluid rounded shadow-sm" alt="Imagen del viaje">
            </div>`).join('') +
          '</div>';
      }

      container.insertAdjacentHTML('beforeend', `
        <div class="timeline ${lado}">
          <div class="card">
            <div class="card-body p-4">
              <h3 class="card-title mb-3">${viaje.title}</h3>
              <p class="card-text mb-4">${viaje.description.replace(/\n/g,'<br>')}</p>
              ${imagesHTML}
            </div>
          </div>
        </div>
      `);

      lado = lado === 'left' ? 'right' : 'left';
    });

    // Bloque final
    container.insertAdjacentHTML('beforeend', `
      <div class="timeline-center">
        <div class="card">
          <div class="card-body p-4 text-center">
            <h3>Fin del recorrido</h3>
            <p class="mb-0">Aquí acaba el timeline de mis viajes... de momento.</p>
          </div>
        </div>
      </div>
    `);
  });
</script>

</body>
</html>

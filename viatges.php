<!DOCTYPE html>
<html lang="es">
<?php include 'snippets/head' ?>
<body>
    <?php include 'snippets/header' ?>
    <h1 class="blueTitle">/Viatges</h1>
    <main>
        <div class="container my-5">
          <!-- Introductory Card -->
          <div class="card mb-5">
              <img src="images/mapa.jpg" class="card-img-top" alt="Mapa de viatges"/>
              <div class="card-body">
                  <p class="card-text">
                      En la meva curta vida no he viatjat molt, i quasi tots els viatges els he fet dins de Catalunya.
                      De vegades alguna escapada a la resta de l'estat i un parell d'ocasions a la frontera francesa. <br>
                      Aquest és un mapa que em sembla divertit de fer. He marcat les rutes i llocs on he trepitjat a peu,
                      cotxe o ferrocarril. Simula el "fog war" típic dels videojocs en el que el mapa es va desbloquejant a mesura que hi avances.
                  </p>
              </div>
          </div>        
        </div>
        <section>
        <div class="container py-5">
          <div class="main-timeline">
            <div class="timeline-year">2024</div>
            <div class="timeline left">
              <div class="card">
                <div class="card-body p-4">
                  <h3>Viaje 6</h3>
                  <p class="mb-0">...</p>
                </div>
              </div>
            </div>
            <div class="timeline right">
              <div class="card">
                <div class="card-body p-4">
                  <h3>Viaje 5</h3>
                  <p class="mb-0">...</p>
                </div>
              </div>
            </div>
            <div class="timeline-year">2023</div>
            <div class="timeline left">
              <div class="card">
                <div class="card-body p-4">
                  <h3>Viaje 4</h3>
                  <p class="mb-0">...</p>
                </div>
              </div>
            </div>
            <div class="timeline-year">2022</div>
            <div class="timeline right">
              <div class="card">
                <div class="card-body p-4">
                  <h3>Viaje 3</h3>
                  <p class="mb-0">...</p>
                </div>
              </div>
            </div>
            <div class="timeline left">
              <div class="card">
                <div class="card-body p-4">
                  <h3>Viaje 2</h3>
                  <p class="mb-0">...</p>
                </div>
              </div>
            </div>
            <div class="timeline-year">2019</div>
            <div class="timeline right">
              <div class="card">
                <div class="card-body p-4">
                  <h3>Viaje 1</h3>
                  <p class="mb-0">...</p>
                </div>
              </div>
            </div>
            <div class="timeline-year">&lt;2019</div>
            <div class="timeline-center">
              <div class="card">
                <div class="card-body p-4 text-center">
                  <h3>Fin del recorrido</h3>
                  <p class="mb-0">Aquí acaba el timeline de mis viajes... de momento.</p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>
    </main>
</body>

<style>
  /* The actual timeline (the vertical ruler) */
  .main-timeline {
    position: relative;
  }

  /* The actual timeline (the vertical ruler) */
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

  /* Container around content */
  .timeline {
    position: relative;
    background-color: inherit;
    width: 50%;
  }

  /* The circles on the timeline */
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

  /* Place the container to the left */
  .left {
    padding: 0px 40px 20px 0px;
    left: 0;
  }

  /* Place the container to the right */
  .right {
    padding: 0px 0px 20px 40px;
    left: 50%;
  }

  /* Add arrows to the left container (pointing right) */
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

  /* Add arrows to the right container (pointing left) */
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

  /* Fix the circle for containers on the right side */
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
    margin: 30px auto 100px;
    z-index: 1;
  }  

  .timeline-center {
    position: relative;
    width: 50%;
    left: 50%;
    transform: translateX(-50%);
    padding: 0 0 20px 0;
    z-index: 2; /* ¡Asegura que está por encima de la línea! */
  }

  /* Media queries - Responsive timeline on screens less than 600px wide */
  @media screen and (max-width: 600px) {
    /* Place the timelime to the left */
    .main-timeline::after {
      left: 31px;
    }

    /* Full-width containers */
    .timeline {
      width: 100%;
      padding-left: 70px;
      padding-right: 25px;
    }

    /* Make sure that all arrows are pointing leftwards */
    .timeline::before {
      left: 60px;
      border: medium solid white;
      border-width: 10px 10px 10px 0;
      border-color: transparent white transparent transparent;
    }

    .timeline-year {
        left: 7px;         /* alinea la burbuja del año con la barra en móvil */
        transform: none;    /* elimina el translate porque no hace falta en móvil */
        margin-left: 0;     /* asegura que no se desplace hacia el centro */
    }

    /* Make sure all circles are at the same spot */
    .left::after,
    .right::after {
      left: 18px;
    }

    .left::before {
      right: auto;
    }

    /* Make all right containers behave like the left ones */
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
</html>

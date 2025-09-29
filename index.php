<!DOCTYPE html>
<html lang="es">
<?php include 'includes/head' ?>
<body>
    <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        include 'includes/header';
    ?>

    <!-- <h1 class="blueTitle">/Dei</h1> -->
    <main>
        <div class="row container">
            <div class="col-4">
                <p>hola, soc Dei.</p>
                <p>treballo dissenyant pàgines web i aplicacions</p>
                <p>això és un petit repositori on pretenc guardar coses de la meva vida personal i projectes aplicant el que vaig aprenent de la meva vida laboral</p>
                <p>m'agrada la fotografia i passetjar</p>
                <!-- <p class="mt-5">hola, soy Dei.</p>
                <p>trabajo diseñando páginas web y aplicaciones </p>
                <p>esto es un pequeño repositorio donde pretendo guardar cosas de mi vida personal y proyectos aplicando lo que voy aprendiendo de mi vida laboral</p> -->
            </div>
            <div class="col-8 border-start d-flex flex-column">
                <img src="images/globohtml.jpg" alt="" class="img-fluid">
                <div class="mt-auto text-end">
                    <span>autor desconegut</span>
                </div>
            </div>
        </div>
    </main>
    <?php include 'includes/footer' ?>
</body>
</html>
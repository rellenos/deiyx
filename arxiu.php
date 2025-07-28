<!DOCTYPE html>
<html lang="es">

<?php include 'includes/head' ?>

<body>
    <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        include 'includes/header';
    ?>

    <!-- <h1 class="blueTitle">/Arxiu</h1> -->

    <main>
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./index.php">Inici</a></li>
                <li class="breadcrumb-item active" aria-current="page">Arxiu</li>
            </ol>
        </nav>
        <div class="container">
            <div class="row">
                <!-- <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">DIBUIXOS</h5>
                            <p class="card-text"></p>
                            <a href="#" class="btn btn-primary">Anar als dibuixos</a>
                        </div>
                    </div>
                </div> -->
                <!-- <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">GELATS</h5>
                            <p class="card-text"></p>
                            <a href="#" class="btn btn-primary">Anar als gelats</a>
                        </div>
                    </div>
                </div> -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">MÚSICA</h5>
                            <p class="card-text"></p>
                            <a href="./ej_htmlcss.html" class="btn btn-primary">Anar a la música</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">PEL·LICULES I SERIES</h5>
                            <p class="card-text"></p>
                            <a href="./ej_htmlcss.html" class="btn btn-primary">Anar a les pelis</a>
                        </div>
                    </div>
                </div>
                <!-- <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">RENDERS</h5>
                            <p class="card-text"></p>
                            <a href="#" class="btn btn-primary">Anar als renders</a>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
        
        
    </main>
    <?php include 'includes/footer' ?>

</body>

</html>
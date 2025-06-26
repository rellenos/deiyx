<!DOCTYPE html>
<html lang="es">

<head>
    <meta content="dark light" name="color-scheme">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cosas</title>
    <link rel="shortcut icon" href="./images/favicon.png" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="./css/styles.css">
    <script src="./scripts/functions.js"></script>
</head>

<body>
     <?php include 'snippets/header' ?>
    <h1 class="blueTitle">/Arxiu</h1>

    <main>
        <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="./index.php">Inicio</a></li>
                <li class="breadcrumb-item active" aria-current="page">Cosas</li>
            </ol>
        </nav>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">DIBUJOS</h5>
                            <p class="card-text"></p>
                            <a href="#" class="btn btn-primary">Ves a los dibujos</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">HELADOS</h5>
                            <p class="card-text"></p>
                            <a href="#" class="btn btn-primary">Ves a los helados</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">MÚSICA</h5>
                            <p class="card-text"></p>
                            <a href="./ej_htmlcss.html" class="btn btn-primary">Ves a la música</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">RENDERS</h5>
                            <p class="card-text"></p>
                            <a href="#" class="btn btn-primary">Ves a los renders</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">VIAJES</h5>
                            <p class="card-text"></p>
                            <a href="viatges.php" class="btn btn-primary">Ves a los viajes</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="card mb-3">
                        <img src="./images/512px-doc-logo.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">WEBS DE INTERÉS</h5>
                            <p class="card-text"></p>
                            <a href="webs.php" class="btn btn-primary">Ves a las webs</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        
    </main>
    <?php include 'snippets/footer' ?>

</body>
<script>includeHTML()</script>

</html>
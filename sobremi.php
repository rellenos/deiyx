<!DOCTYPE html>
<html lang="es">
<?php include 'snippets/head' ?>
<body>
    <?php include 'snippets/header' ?>
    <h1 class="blueTitle">/Sobre mi</h1>
    <main>
        <section class="container align-center">
            <h2 class="text-decoration-underline">Qui sóc</h2>
            <p>Hola!</p>
        </section>
        <section class="container align-center">
            <!-- <h2 class="text-decoration-underline">Contacte</h2> -->
            <!-- <h4>Mail</h4>
            <div class="flexRow">
                <div class="styleBox">-</div>
                <i class="fa-solid fa-paper-plane"></i>
                <i class="fa-solid fa-copy"></i>
            </div> -->
            <div class="row">
                <!-- Columna izquierda -->
                <div class="col-md-6">
                    <h4>Instagram</h4>
                    <div class="flexRow mb-3">
                        <div class="styleBox">@fotopicturas</div>
                        <a href="https://www.instagram.com/fotopicturas" target="_blank"><i class="fa-solid fa-link ms-2"></i></a>
                    </div>

                    <h4>Twitter</h4>
                    <div class="flexRow mb-3">
                        <div class="styleBox">@deicedcream</div>
                        <a href="https://twitter.com/deicedcream" target="_blank"><i class="fa-solid fa-link ms-2"></i></a>
                    </div>
                </div>

                <!-- Columna derecha -->
                <div class="col-md-6">
                    <h4>GitHub</h4>
                    <div class="flexRow mb-3">
                        <div class="styleBox">rellenos</div>
                        <a href="https://www.github.com/rellenos" target="_blank"><i class="fa-solid fa-link ms-2"></i></a>
                    </div>

                    <h4>Discord</h4>
                    <div class="discord-block">
                        <div class="flexRow mb-3">
                            <div class="styleBox">deiyx</div>
                            <i class="fa-solid fa-paper-plane ms-2"></i>
                            <i class="fa-solid fa-copy ms-2"></i>
                        </div>
                    </div>
                </div>
            </div>


        </section>
    </main>
    <?php include 'snippets/footer' ?>
</body>
<script>includeHTML()</script>    
</html>

<style>
    .styleBox {

  font-family: monospace;
}
</style>
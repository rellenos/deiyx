<!DOCTYPE html>
<html lang="es">
<style>
    .styleBox {

    font-family: monospace;
    }
</style>
<?php include 'includes/head' ?>
<body>
    <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        include 'includes/header';
    ?>
    <main>
        <section class="container align-center">
            <p>Hola!</p>
        </section>
        <section class="container align-center">
            <div class="row">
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
    <?php include 'includes/footer' ?>
</body>
<script>includeHTML()</script>    
</html>
<!DOCTYPE html>
<html lang="es">
<head>
    <?php include 'includes/head'; ?>
<style>
    .weboteca-columns {
        width: 80%;
        margin: 0 auto;
        display: flex;
        flex-direction: row;
        gap: 2rem;
        align-items: flex-start; /* 🔹 Esto evita que se estiren */
    }


    .weboteca-columns .column {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    @media (max-width: 992px) {
        .weboteca-columns {
            flex-direction: column;
        }
    }

    .weboteca-accordion {
        background-color: var(--bg);
        border-radius: 10px;
        box-shadow: 0 0 3px 0 var(--blue);
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .weboteca-accordion summary {
        cursor: pointer;
        /* padding: 1rem; */
        font-weight: bold;
        font-size: 1.1rem;
        color: var(--font);
        transition: background-color 0.3s;
        list-style: none;
    }

    .weboteca-accordion[open] summary {
        background-color: rgba(4, 192, 254, 0.2);
    }

    .weboteca-accordion summary::-webkit-details-marker {
        display: none;
    }

    .weboteca-accordion ul {
        padding: 0.5rem 1.5rem 1rem 1.5rem;
    }

    .weboteca-accordion li {
        margin: 0.3rem 0;
    }

    .weboteca-accordion a {
        color: var(--font);
        text-decoration: none;
        transition: color 0.2s;
    }

    .weboteca-accordion a:hover {
        color: var(--blue);
    }

    .weboteca-columns {
        width: 80% !important;
        margin: 0 auto !important;
        display: flex !important;
        flex-direction: row !important;
        gap: 2rem !important;
    }

    .weboteca-columns .column {
        flex: 1 !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 1.5rem !important;
    }

    .weboteca-columns section {
        width: auto !important;
        flex-direction: unset !important;
        align-items: unset !important;
    }

    .weboteca-columns details {
        margin: 0 !important;
    }

</style>

</head>
<body>
    <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        include 'includes/header';
    ?>

    <main>
        <section class="weboteca-columns">
            <!-- 📌 COLUMNA IZQUIERDA -->
            <div class="column">
                <!-- Ferrocarrils i transport -->
                <details class="weboteca-accordion">
                    <summary>🚆 Ferrocarrils i transport</summary>
                    <ul>
                        <li><a href="https://www.trenscat.cat/" target="_blank">Trenscat</a></li>
                        <li><a href="https://albertguillaumes.cat/intervals/" target="_blank">Intervalos de metro</a></li>
                        <li><a href="https://barcelona-metro.netlify.app" target="_blank">Juego de estaciones de Metro de Barcelona</a></li>
                        <li><a href="http://estacions.albertguillaumes.cat" target="_blank">Estaciones en 3D</a></li>
                        <li><a href="https://cartometro.com" target="_blank">Mapas ferroviarios</a></li>
                        <li><a href="https://www.chronotrains.com/es" target="_blank">¿Hasta dónde puedes viajar en tren en Europa?</a></li>
                        <li><a href="https://www.femvalles.cat" target="_blank">Femvalles</a></li>
                        <li><a href="https://cosacostra.com" target="_blank">Tienda de cojines de trenes</a></li>
                        <li><a href="https://es.electrotren.com" target="_blank">Electrotren</a></li>
                        <li><a href="https://transportpublic.org/" target="_blank">Promoció del Transport Públic</a></li>
                        <li><a href="https://www.flickr.com/people/157697012@N05/" target="_blank">Trenes de LEGO (Imanol)</a></li>
                        <li><a href="https://ferroviaria.cat/" target="_blank">Ferroviària</a></li>
                        <li><a href="https://museutransport.cat/" target="_blank">Museu del Transport de Barcelona</a></li>
                        <li><a href="https://www.transport.cat/" target="_blank">Fòrum del Transport Català</a></li>
                        <li><a href="https://www.trenvista.net/" target="_blank">Trenvista</a></li>
                        <li><a href="https://lunamoreno.itch.io/rodalies" target="_blank">Día gens extraordinari</a></li>
                    </ul>
                </details>

                <!-- Mapes -->
                <details class="weboteca-accordion">
                    <summary>🗺️ Mapes</summary>
                    <ul>
                        <li><a href="https://www.google.com/maps/d/u/0/viewer?mid=1TD0xlObQe3tfNNn2-dN3dTDW9_w2CAM&ll=39.87541133027746%2C7.33951989552191&z=3" target="_blank">Mapa de castillos</a></li>
                        <li><a href="https://cartotecadigital.icgc.cat/digital/collection/minutes/id/951/" target="_blank">Mapa antiguo de Barberà</a></li>
                        <li><a href="https://bdvcastell.wordpress.com/" target="_blank">Castell BDV</a></li>
                        <li><a href="https://visors.icgc.cat/ulldeltemps/#12/41.39021/2.15401" target="_blank">Visor histórico ICGC</a></li>
                        <li><a href="https://fitzlab.shinyapps.io/cityapp/" target="_blank">Así será el clima de tu ciudad en el futuro</a></li>
                    </ul>
                </details>
            </div>

            <!-- 📌 COLUMNA DERECHA -->
            <div class="column">
                <!-- Oci i cultura -->
                <details class="weboteca-accordion">
                    <summary>🎬 Oci i cultura</summary>
                    <ul>
                        <li><a href="https://letterboxd.com/conchiclator/list/movies-that-sound-like-fortnite-locations/" target="_blank">Películas que suenan a sitios de Fortnite</a></li>
                        <li><a href="https://letterboxd.com/teenagebabyrage/list/that-one-scene-in-lazy-town/" target="_blank">Películas que parecen esa escena de Lazy Town</a></li>
                        <li><a href="https://letterboxd.com/_replicant_/list/meteoritos/" target="_blank">Películas de meteoritos</a></li>
                        <li><a href="https://falconbricks.com/" target="_blank">Noticias de LEGO</a></li>
                    </ul>
                </details>

                <!-- Eines -->
                <details class="weboteca-accordion">
                    <summary>🛠️ Eines</summary>
                    <ul>
                        <li><a href="https://archive.is/" target="_blank">Leer artículos sin suscribirse</a></li>
                        <li><a href="https://web.archive.org/" target="_blank">Wayback Machine</a></li>
                        <li><a href="https://eternalboxmirror.xyz/jukebox_index.html" target="_blank">Eternal Jukebox (Obsoleto pero funcional)</a></li>
                        <li><a href="https://www.tomforth.co.uk/circlepopulations/" target="_blank">Población en un círculo</a></li>
                        <li><a href="https://anvaka.github.io/city-roads/?" target="_blank">City Roads</a></li>
                        <li><a href="https://azgaar.github.io/Fantasy-Map-Generator/" target="_blank">Generador de mapas fantásticos</a></li>
                        <li><a href="https://app.monopro.org/pixel/" target="_blank">Pixelador</a></li>
                        <li><a href="https://saferlayer.com/" target="_blank">SaferLayer</a></li>
                    </ul>
                </details>
            </div>
        </section>
    </main>

    <?php include 'includes/footer'; ?>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <?php include 'includes/head'; ?>
    <style>
        .weboteca-columns {
            margin: 0 auto;
            display: flex;
            flex-direction: row;
            gap: 2rem;
            align-items: flex-start;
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
            font-weight: bold;
            font-size: 1.1rem;
            color: var(--font);
            transition: background-color 0.3s;
            list-style: none;
        }

        .weboteca-accordion[open] summary {
            background-color: transparent;
        }

        .weboteca-accordion summary::-webkit-details-marker {
            display: none;
        }

        .weboteca-accordion ul {
            margin-top: 1rem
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

        .weboteca-columns details {
            margin: 0 !important;
        }

    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>
<body>
    <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        include 'includes/header';
    ?>

    <main>
        <div class="container">
            <section class="weboteca-columns">
                <!-- 📌 COLUMNA IZQUIERDA -->
                <div class="column">

                    <details class="weboteca-accordion">
                        <summary><i class="fa-solid fa-train"></i> Ferrocarrils i transport</summary>
                        <ul>
                            <li><a href="https://www.trenscat.cat/" target="_blank">Trenscat</a></li>
                            <li><a href="https://www.femvalles.cat" target="_blank">Femvalles</a></li>
                            <li><a href="https://positren.nebulacodex.com/?pos=42.31920874079873,-8.63903045654297,11" target="_blank">Trenes a tiempo real</a></li>
                            <li><a href="https://pantallas-estaciones-adif.lovable.app/" target="_blank">Pantallas ADIF</a></li>
                            <li><a href="https://www.adif.es/comunicacion-prensa/diccionario-ferroviario" target="_blank">Diccionario ferroviario</a></li>
                            <li><a href="https://albertguillaumes.cat/intervals/" target="_blank">Intervalos de metro</a></li>
                            <li><a href="https://barcelona-metro.netlify.app" target="_blank">Juego de estaciones de metro</a></li>
                            <li><a href="http://estacions.albertguillaumes.cat" target="_blank">Estaciones en 3D</a></li>
                            <li><a href="https://www.londonunderground.live/" target="_blank">Metro Londres en directo</a></li>
                            <li><a href="https://cartometro.com" target="_blank">Mapas ferroviarios</a></li>
                            <li><a href="https://www.chronotrains.com/es" target="_blank">Chronotrains</a></li>
                            <li><a href="https://es.electrotren.com" target="_blank">Electrotren</a></li>
                            <li><a href="https://transportpublic.org/producte/poster-catalunya-sobre-rails/" target="_blank">Póster Catalunya sobre rails</a></li>
                            <li><a href="https://transportpublic.org/producte/poster-de-la-xarxa-ferroviaria-catalana/" target="_blank">Póster xarxa ferroviaria</a></li>
                        </ul>
                    </details>

                    <details class="weboteca-accordion">
                        <summary><i class="fa-solid fa-map"></i> Mapes i geografia</summary>
                        <ul>
                            <li><a href="https://www.google.com/maps/d/u/0/viewer?mid=1TD0xlObQe3tfNNn2-dN3dTDW9_w2CAM&ll=39.87541133027746%2C7.33951989552191&z=3" target="_blank">Castells de la Corona d'Aragó</a></li>
                            <li><a href="https://cartotecadigital.icgc.cat/digital/collection/minutes/id/951/" target="_blank">Mapa antic de Barberà</a></li>
                            <li><a href="https://visors.icgc.cat/ulldeltemps/#12/41.39021/2.15401" target="_blank">Visor històric</a></li>
                            <li><a href="https://visors.icgc.cat/comparador-historic" target="_blank">Visor històric (Nova versió)</a></li>
                            <li><a href="https://www.tomforth.co.uk/circlepopulations/" target="_blank">Població en un cercle</a></li>
                            <li><a href="https://www.maps.ie/population" target="_blank">Població en un àrea</a></li>
                            <li><a href="https://nuclearsecrecy.com/nukemap/" target="_blank">Nukemap</a></li>
                            <li><a href="https://fitzlab.shinyapps.io/cityapp/" target="_blank">Així serà el clima a la teva ciutat a l'any...</a></li>
                            <li><a href="https://maer-catalunya.vercel.app" target="_blank">Medis aèris de Catalunya</a></li>
                            <li><a href="https://www.atm.cat/documents/20121/103247/pdI+2021-2030+Plànol+proposta+d%27actuacions.+Fase+A.jpg/2d8905b6-dd59-1c77-dcb5-0ee1cea39d34?t=1642584517363" target="_blank">Pla Director d'Infraestructures</a></li>
                            <li><a href="https://sig.gencat.cat/visors/hipermapa.html?background=icgc_mapa_estandard&bg_transp=1&BBOX=-51568,4430393,831927,4819055&layers=ATMOSFERA_MAPA_SQM_2024&styles=0&transparency=1">Contaminació luminíca de Catalunya</a></li>
                        </ul>
                    </details>

                    <details class="weboteca-accordion">
                        <summary><i class="fa-solid fa-screwdriver-wrench"></i> Eines</summary>
                        <ul>
                            <li><a href="https://archive.is/" target="_blank">Llegir articles sense subscribir-se</a></li>
                            <li><a href="https://web.archive.org/" target="_blank">Wayback Machine</a></li>
                            <li><a href="https://eternalboxmirror.xyz/jukebox_index.html" target="_blank">Eternal Jukebox (Obsolet però funcional)</a></li>
                            <li><a href="https://www.tomforth.co.uk/circlepopulations/" target="_blank">Població en un cercle</a></li>
                            <li><a href="https://www.maps.ie/population" target="_blank">Població en un àrea</a></li>
                            <li><a href="https://anvaka.github.io/city-roads/?" target="_blank">Renderitza cualsevol carretera d'una ciutat</a></li>
                            <li><a href="https://azgaar.github.io/Fantasy-Map-Generator/" target="_blank">Generador de mapes fantàstics</a></li>
                            <li><a href="https://app.monopro.org/pixel/" target="_blank">Pixelador</a></li>
                            <li><a href="https://saferlayer.com/" target="_blank">SaferLayer</a></li>
                        </ul>
                    </details>

                    <details class="weboteca-accordion">
                        <summary><i class="fa-solid fa-film"></i> Cinema i llistes</summary>
                        <ul>
                            <li><a href="">El meu Letterboxd</a></li>
                            <li><a href="https://letterboxd.com/conchiclator/list/movies-that-sound-like-fortnite-locations/" target="_blank">Películas que suenan a sitios de Fortnite</a></li>
                            <li><a href="https://letterboxd.com/teenagebabyrage/list/that-one-scene-in-lazy-town/" target="_blank">Películas que parecen esa escena de Lazy Town</a></li>
                            <li><a href="https://letterboxd.com/_replicant_/list/meteoritos/" target="_blank">Películas de meteoritos</a></li>
                        </ul>
                    </details>
                </div>
                <!-- 📌 COLUMNA DERECHA -->
                <div class="column">
                    <details class="weboteca-accordion">
                        <summary><i class="fa-solid fa-cart-shopping"></i> Botigues i productes</summary>
                        <ul>
                            <li><a href="https://cosacostra.com" target="_blank">Tienda de cojines de trenes</a></li>
                            <li><a href="https://tabarnia.org/tienda/producto/dni-de-tabarnia/" target="_blank">DNI de Tabarnia</a></li>
                            <li><a href="https://www.ebay.es/itm/114970664001" target="_blank">Póster central nuclear</a></li>
                            <li><a href="https://barretines.cat/productes/" target="_blank">Barretines</a></li>
                        </ul>
                    </details>

                    <details class="weboteca-accordion">
                        <summary><i class="fa-solid fa-gamepad"></i> Jocs i creativitat</summary>
                        <ul>
                            <li><a href="https://lunamoreno.itch.io/rodalies" target="_blank">Dia gens extraordinari</a></li>
                            <li><a href="https://www.flickr.com/people/157697012@N05/" target="_blank">Trenes de Lego (usuario 1)</a></li>
                            <li><a href="https://www.flickr.com/photos/197070635@N04/" target="_blank">Trenes de Lego (usuario 2)</a></li>
                            <li><a href="https://basquecraft.com" target="_blank">Basquecraft</a></li>
                        </ul>
                    </details>

                    <details class="weboteca-accordion">
                        <summary><i class="fa-solid fa-globe"></i> Altres recursos</summary>
                        <ul>
                            <li><a href="https://x.com/Crono2021/status/1848312204132565504" target="_blank">Tutorial Stremio</a></li>
                            <li><a href="https://gp wallpapers: https://drive.google.com/drive/u/0/folders/1tz0PLoWdb6joygM-rVdBoTXADdotl33Y" target="_blank">GP Wallpapers</a></li>
                            <li><a href="https://www.radiacode.com/es?ref=36dqintfc0h&utm_source=youtube&utm_medium=integration&utm_campaign=CienciaDeSofa&from=tracker#models" target="_blank">Radiacode</a></li>
                            <li><a href="https://bushcraftspain.es" target="_blank">Bushcraft Spain</a></li>
                            <li><a href="https://aeroclub.es/ca/" target="_blank">Aeroclub Sabadell</a></li>
                            <li><a href="https://bdvcastell.wordpress.com/" target="_blank">Castell BDV</a></li>
                            <li><a href="https://www.escrapalia.com/es" target="_blank">Subastas industriales</a></li>
                            <li><a href="https://urbanity.one/" target="_blank">Foro urbanismo</a></li>
                            <li><a href="https://archive.is/" target="_blank">Leer artículos sin suscribirse</a></li>
                            <li><a href="https://www.wikibarrio.es/" target="_blank">Estadísticas España</a></li>
                            <li><a href="https://www.virustotal.com/gui/home/upload" target="_blank">Escáner de virus universal</a></li>
                            <li><a href="https://saferlayer.com/" target="_blank">Saferlayer</a></li>
                        </ul>
                    </details>
                </div>
            </section>
        </div>
    </main>

    <?php include 'includes/footer'; ?>
</body>
</html>

<?=startSection()?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="<?=resource("css/asignatura.css")?>">

<?=endSection("Components.header","header",array("title"=>$data["NOMBRE_ASIG"]))?>

    <nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Guía de Recursos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?= route("home.index") ?>">Inicio</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="index-sidebar">
        <h5>Índice</h5>
        <a href="#programas">Programas/Simuladores</a>
        <a href="#instrucciones">Instrucciones</a>
        <a href="#documentos">Documentos/Artículos</a>
    </div>

    <div class="container">
        <!-- Barra de búsqueda -->
        <div class="search-container">
            <input type="text" id="searchInput" placeholder="Buscar programa, instrucciones o documentación..." onkeyup="filterContent()">
        </div>

        <section id="introduccion" class="content-section">
            <h2><?=$data["NOMBRE_ASIG"]?></h2>
        </section>

        <section id="programas" class="content-section">
            <h2>Programas/Simuladores</h2>
            <ul id="programList">
                <?php foreach($data["prog"] as $item):?>
                <li class="content-item">
                    <a href="<?=$item["ENLACE"]?>" target="_blank" class="enlace-boton"><?=$item["NOMBRE"]?></a>
                    <a href="#instrucciones" class="instrucciones">Instrucciones</a>
                </li>
                <?php endforeach;?>
                
            </ul>
        </section>

        <section id="instrucciones" class="content-section">
            <h2>Instrucciones</h2>
            <ul id="instructionList">
            <?php foreach($data["inst"] as $item):?>

                <li class="content-item">
                    <div class="video-container" onclick='window.open("<?=$item["ENLACE"]?>", "_blank")'>
                        <iframe src="<?=$item["ENLACE"]?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                    <a class="enlace-boton" style="display:inline-block"><?=$item["NOMBRE"]?></a>
                </li>
            <?php endforeach;?>
                
            </ul>
        </section>

        <!-- Documentos/Artículos con Carrusel -->
        <section id="documentos" class="content-section">
            <h2>Documentos/Artículos</h2>
            <div id="documentCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach($data["doc"] as $indice => $item):?>
                    
                    <div class="carousel-item <?=$indice==0 ?"active":"" ?>  content-item">
                        <div class="d-flex align-items-center">
                            <img src="<?=$item["ICON"]?>" alt="<?=$item["NOMBRE"]?>" class="me-3">
                            <div>
                                <h5><?=$item["NOMBRE"]?></h5>
                                <p><a href="<?=$item["ENLACE"]?>" target="_blank" class="enlace-boton">Documentación</a></p>
                                
                            </div>
                        </div>
                    </div>
                    <?php endforeach;?>     
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#documentCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Anterior</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#documentCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Siguiente</span>
                </button>
            </div>
        </section>
    </div>

    

<?= startSection()?>
<footer class="footer">
    <p>"La única forma de hacer un gran trabajo es amar lo que haces." - Steve Jobs</p>
    <p>Universidad Simón Bolívar</p>
    <p>Dirección: Carrera 59 # 59-65, Barranquilla, Colombia</p>
    <p>Atención a estudiantes PBX: +57 (605) 3185510 PBX +57 (605) 3444333 Fax: +57 (605) 3682892</p>
    <div>
        <a href="https://www.instagram.com/unisimon/" target="_blank">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="Instagram"
            width="30">
        </a>
        <a href="https://www.facebook.com/unisimonbolivar" target="_blank">
            <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/Facebook_f_logo_%282019%29.svg"
            alt="Facebook" width="30">
        </a>
    </div>
</footer>
<script src="<?= resource("js/page/Asignatura.js") ?>"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<?=endSection("Components.footer","footer")?>
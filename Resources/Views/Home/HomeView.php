<?=startSection()?>

<link rel="stylesheet" href="<?=resource("css/home.css")?>">

<?=endSection("Components.header","header")?>

<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Guía de Recursos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#buscar">Buscar</a>
                    </li>
                    <li class="nav-item">
                        
                        <a class="nav-link" href="<?= route("config.index") ?>">
                        <i class="fa fa-cog"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        
                        <a class="nav-link" href="<?= route("login.exit") ?>">
                        <i class="fa fa-power-off"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://blogs.ucontinental.edu.pe/wp-content/uploads/2017/07/ingenieria-de-sistemas-e-informatica.jpg" class="d-block w-100" alt="Bienvenido a la Guía de Recursos">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Bienvenido a la Guía de Recursos</h5>
                    <p>Encuentra tutoriales y recursos para tus actividades en los laboratorios.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://blogs.unitec.mx/hubfs/Imported_Blog_Media/retos-que-enfrentaras-si-estudias-una-ingenieria-en-sistemas-5-2.jpg" class="d-block w-100" alt="Guía de Recursos - Ingeniería de Sistemas">
                <div class="carousel-caption d-none d-md-block">
                    <h5>Guía de Recursos</h5>
                    <p>Recursos para Ingeniería de Sistemas en la Universidad Simón Bolívar.</p>
                </div>
            </div>
            <div class="carousel-item">
                <a href="https://www.unisimon.edu.co/pregrados/ingenieria-de-sistemas-acreditado/barranquilla">
                    <img src="https://unisimon.edu.co/showimagen/showimage/noticias/20190117174359_0.jpg" class="d-block w-100" alt="Ingeniería de Sistemas en la Simón">
                </a>
                <div class="carousel-caption d-none d-md-block">
                    <h5>Ingeniería de Sistemas en la Simón</h5>
                    <p>Haz clic para más información sobre el programa de Ingeniería de Sistemas.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <section id="buscar" class="py-5 section-margin">
        <div class="container">
            <h2 class="text-center">Asignaturas</h2>
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control mb-3" id="search" placeholder="Buscar asignatura...">
                </div>
            </div>
            <div class="row" id="subjects"></div>
        </div>
    </section>

    <footer class="footer">
        <p>"La única forma de hacer un gran trabajo es amar lo que haces." - Steve Jobs</p>
        <p>Universidad Simón Bolívar</p>
        <p>Dirección: Carrera 59 # 59-65, Barranquilla, Colombia</p>
        <p>Atención a estudiantes
            PBX: +57 (605) 3185510
            PBX +57 (605) 3444333
            Fax : +57 (605) 3682892</p>
        <div>
            <a href="https://www.instagram.com/unisimon/" target="_blank">
                <img src="https://upload.wikimedia.org/wikipedia/commons/a/a5/Instagram_icon.png" alt="Instagram" width="30">
            </a>
            <a href="https://www.facebook.com/unisimonbolivar" target="_blank">
                <img src="https://upload.wikimedia.org/wikipedia/commons/5/51/Facebook_f_logo_%282019%29.svg" alt="Facebook" width="30">
            </a>
        </div>
    </footer>

<?= startSection()?>
<script src="<?= resource("js/page/Home.js") ?>"></script>
<?=endSection("Components.footer","footer")?>
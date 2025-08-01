
<div class="sidebar">
    <div class="logo_content">
        <div class="logo">
            <i class="fa fa-code icon"></i>
            <div class="logo_name">MagtimusPro</div>
        </div>
        <i class="fa fa-bars" id="btn_menu" onclick="menu_animation()"></i>
    </div>
    <ul class="nav-list">
        <!--

                <li class="nav-item">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="Buscar..." name="" id="txt_buscar">
                    <span class="tooltip">Buscar</span>
                </li>
            -->
     
        <li class="nav-item">
            <a href="<?= route("home.index") ?>" class="<?= is_currentt_route("home.index")?"active":"" ?>">
            <i class="fa fa-home fa-2x"></i>
                <span class="link_name">Inicio</span>
            </a>
            <span class="tooltip">Inicio</span>
        </li>
        <li class="nav-item">
            <a href="<?= route("config.index") ?>" class="<?= is_currentt_route("config.index")?"active":"" ?>">
                <i class="fa fa-cog fa-2x"></i>
                <span class="link_name">Configuraciones</span>
            </a>
            <span class="tooltip">Configuraciones</span>
        </li>
            
    </ul>
    <div class="profile_content">
        <div class="profile">
            <div class="profile_details">
                <i class="fa-sharp fa fa-user-secret"></i>
                <div class="name_job">
                    <h2 class="name"><?= isset($_SESSION["usuario"]) ? $_SESSION["usuario"] : "-" ?></h2>
                    
                    <a onclick="exit_sesion()">
                        exit
                        <i class="fa-solid fa-right" id="logout"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
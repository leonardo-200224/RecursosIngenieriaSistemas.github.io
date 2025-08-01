<?= startSection(); ?>

<div class="row">

    <div class="col-lg-5">
        <div class="widget-small primary coloured-icon">

            <i class="icon fa fa-cogs fa-3x"></i>

            <div class="info">
                <h4>Usuarios</h4>
                <p>Configuracion de usuarios</p>
                <a href="<?= route("User.index") ?>" class="btn btn-light">Cambiar Configuraciones <i class="fa fa-chevron-right"></i></a>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="widget-small primary coloured-icon">

        <i class="icon fa fa-quote-right fa-3x"></i>

            <div class="info">
                <h4>Blog</h4>
                <p>Configuracion de contenido del blog</p>
                <a href="<?= route("contenido.index") ?>" class="btn btn-light">Cambiar Configuraciones <i class="fa fa-chevron-right"></i></a>
            </div>
        </div>
    </div>
</div>
<?php
$content_body = endSection(
    "Components.Panel",
    "card_body",
    array(
        "page_title" => "Configuraciones",
        "icon" => "fa fa-cogs",
        "breadcrumb" => array("Configuraciones")
    )
);
?>

<?= get_component("Components.body", compact("content_body")) ?>
<?= startSection()?>

<script src="<?= resource("js/page/Contenido.js") ?>"></script>

<?php
$footer = endSection2();
$page_title = "Contenido";
$breadcrumb = array("Configuración", "Contenido");
$card_body = get_component("Contenido.Contenido_Table");
$icon ="fa fa-quote-right";

$content_body= get_component(
    "Components.Panel",
    compact(
        "icon",
        "page_title",
        "card_body",
        "breadcrumb"
    )
);
?>

<?= get_component("Components.body",compact("content_body","footer"))?>
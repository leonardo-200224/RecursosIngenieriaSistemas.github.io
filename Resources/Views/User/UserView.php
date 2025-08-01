<?= startSection()?>

<script src="<?= resource("js/page/Usuarios.js") ?>"></script>

<?php
$footer = endSection2();
$page_title = "Usuarios";
$breadcrumb = array("Configuración", "Usuarios");
$card_body = get_component("User.User_Table");
$icon ="fa-solid fa-user-cog";

$content_body= get_component(
    "Components.Panel",
    compact(
        "icon",
        "page_title",
        "breadcrumb",
        "card_body"
    )
);
?>

<?= get_component("Components.body",compact("content_body","footer"))?>




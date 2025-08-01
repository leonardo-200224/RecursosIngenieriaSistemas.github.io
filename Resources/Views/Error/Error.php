

<?php startSection();?>

<div class="empty-state" data-height="400" style="height: 400px;">
    <div class="empty-state-icon bg-danger">
        <i class="fa fa-times"></i>
    </div>
    <h2>Oops! <?= isset($title) ? $title : "-" ?></h2>
    <p class="lead">
        <?= isset($content) ? $content : "" ?>
    </p>
    <a class="mt-4 bb" href="javascript:window.history.back();">Regresar a la pagina anterior</a>
</div>

<?php

$content_body = endSection(
    "Components.Panel",
    "card_body",
    array(
        "page_title" => "Error",
        "icon" => "fa fa-exclamation",
        "breadcrumb" => array("Error")
    )
);
?>

<?= get_component("Components.body",compact("content_body"))?>







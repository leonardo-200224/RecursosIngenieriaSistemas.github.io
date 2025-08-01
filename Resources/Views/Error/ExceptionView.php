<?= get_component("Components.header", array("title" => "ERROR")) ?>


<div class="empty-state" data-height="400">
    <div class="empty-state-icon bg-danger">
        <i class="fa fa-times"></i>
    </div>
    <h2><?= isset($title) ? $title : "-" ?></h2>
    <p class="lead">
        <?= isset($content) ? $content : "" ?>
    </p>


    <a class="mt-4 bb" href="javascript:window.history.back();">Regresar a la pagina anterior</a>
</div>



<?= get_component("Components.footer") ?>
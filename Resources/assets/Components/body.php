<?= get_component("Components.header",array("class" => "body")) ?>
<?= get_component("Components.menu") ?>

<div class="content-wrapper">
    <?= $content_body ?>
</div>

<?= get_component("Components.footer",compact("footer")) ?>
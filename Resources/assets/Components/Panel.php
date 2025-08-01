<div class="page-title">
    <div>
        <h1><i class="icon <?=isset($icon)?$icon:"-"?>"></i> <?=isset($page_title)?$page_title:"-"?></h1>
        <p></p>
    </div>
    <div>
        <ul class="breadcrumb">
            <li><i class="fa fa-home fa-lg"></i></li>
            <?php foreach($breadcrumb as $item): ?>
            <li><?=$item?></li>
            <?php endforeach; ?>
        </ul>
    </div>

</div>
<div class="body-content">

    <?= $card_body ?>
</div>
<table class="table compact hover <?= isset($class) ? $class : "" ?>" id="<?= isset($id) ? $id : "" ?>">
    <thead>
        <tr>
            <?php foreach ($columns as $item) : ?>
                <th scope="col"><?= $item ?></th>
            <?php endforeach; ?>
        </tr>
    </thead>
    <tbody>
        
    </tbody>
</table>
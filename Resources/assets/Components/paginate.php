<nav class="d-flex justify-content-between">

            <p>Mostrando <?= $from ?> al <?= $to ?> de <?= $total ?> Resultados</p>

            <ul class="pagination">
                <li class="page-item <?=$prev_page==null?'disabled':''?>">
                    <a class="page-link" href="<?=$prev_page?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>

                <?php for ($i=1;$i<=$last_page;$i++) : ?>

                    <li class="page-item <?=$current_page==$i?'active':''?>">
                        <a class="page-link" href= <?=replace_uri_var("page" ,$i)?> >
                            <?=$i?>
                        </a>
                    </li>
                <?php endfor ?>
                
                <li class="page-item <?=$next_page==null?'disabled':''?>">
                    <a class="page-link" href="<?=$next_page?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            </ul>
        </nav>
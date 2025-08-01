
<div class="tab-content">
<div class="card tab-pane show active" id="Panel_Main" role="tabpanel">
        <div class="card-header" >
            <h4><i class="fa fa-quote-right icon"></i> Lista de Asignaturas</h4>
            <div class="card-header-action">
                <a onclick="frmAsig_onclick()" class="btn btn-primary btn-sm" data-toggle="tab" data-target="Panel_Form">
                    <i class="fa fa-plus"></i>
                </a>                
            </div>
        </div>
        <div class="card-body">
            <?= get_component("Components.Table", array(
                "id" => "tbl_asig",
                "columns" => array("#","Nombre","Estado","")
            )) ?>
        </div>
    </div>

    <?= get_component("Contenido.Contenido_Form") ?>
</div>
    
  


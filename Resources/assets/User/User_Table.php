
<div class="tab-content">
<div class="card tab-pane show active" id="Panel_Main" role="tabpanel">
        <div class="card-header " >
            <h4><i class="fa fa-list-alt icon"></i> Lista de Usuarios</h4>
            <div class="card-header-action">
                <a onclick="frmUsuario_onclick()" class="btn btn-primary btn-sm" data-toggle="tab" data-target="Panel_Form">
                    <i class="fa fa-plus"></i>
                </a>                
            </div>
        </div>
        <div class="card-body">
            <?= get_component("Components.Table", array(
                "id" => "tbl_Users",
                "columns" => array("#","Nombre","Usuario","Estado","")
            )) ?>
        </div>
    </div>

    <?= get_component("User.User_Form") ?>
</div>
    
  


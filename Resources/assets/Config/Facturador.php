<div class="row d-flex justify-content-center tab-content">
    <div class="card col-md-12 show active tab-pane" role="tabpanel" id="Panel_Main">
        <div class="card-header">
            <h4><i class="fa fa-list-alt icon"></i> Lista Facturador</h4>
            <a class="btn btn-primary btn-sm" onclick="frmFacturador_onclick()" data-toggle="tab" data-target="Panel_Form">
                <i class="fa fa-plus"></i>
            </a>
        </div>
        <div class="card-body">
            <?= get_component("Components.Table", array(
                "id" => "tbl_Facturador",
                "columns" => array("#", "FACTURADOR", "")
            )) ?>
        </div>
    </div>

    <div class="card col-md-5 tab-pane" role="tabpanel" id="Panel_Form">
        <div class="card-header line-head">
            <h3 id="title"> <i class="fa fa-file icon"></i> Formulario</h3>
            <a class="btn btn-danger" data-toggle="tab" data-target="Panel_Main">
                <i class="fa fa-close"></i></a>
        </div>
        <div class="card-body ">
            <form method="post" id="frmFacturador" class="needs-validation" onsubmit="DataFacturador_onclick(event);"novalidate>
                <input type="hidden" id="id" name="id">
                <div class="form-floating mb-3">
                    <input required id="FACTURADOR" name="FACTURADOR" class="form-control" type="text" placeholder="Nombre Facturador">
                    <label class="form-label" for="FACTURADOR">FACTURADOR</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
                <div class="d-grid gap-2 mt-3">
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button class="btn btn-primary" type="submit" id="btnAccion">Registrar</button>
                        <a class="btn btn-danger" data-toggle="tab" data-target="Panel_Main" id="btnCancel">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
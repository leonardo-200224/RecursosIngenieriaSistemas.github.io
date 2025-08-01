<div class="row d-flex justify-content-center tab-content">

    <div class="card col-md-12collapse multi-collapse fade  show active tab-pane" role="tabpanel" id="Panel_Main">
        <div class="card-header">
            <h4><i class="fa fa-list-alt icon"></i> Lista Tipo Identificación</h4>
            <a class="btn btn-primary btn-sm" onclick="frmTipo_Id_onclick()" data-toggle="tab" data-target="Panel_Form">
                <i class="fa fa-plus"></i>
            </a>
        </div>
        <div class="card-body">
            <?= get_component("Components.Table", array(
                "id" => "tbl_tipo_id",
                "columns" => array("#", "Tipo Id", "")
            )) ?>
        </div>
    </div>

    <div class="card col-md-5 collapse multi-collapse fade  tab-pane" role="tabpanel" id="Panel_Form">
        <div class="card-header line-head">
            <h3 id="title"> <i class="fa fa-file icon"></i> Formulario</h3>
            <a class="btn btn-danger" data-toggle="tab" data-target="Panel_Main">
                <i class="fa fa-close"></i></a>
        </div>

        <div class="card-body">
            <form method="post" id="frmTipo_Id" class="needs-validation" onsubmit="DataTipo_id_onclick(event);"novalidate>
                <input type="hidden" id="id" name="id">
                <div class="form-floating mb-3">
                    <input id="TIPO_ID" name="TIPO_ID" class="form-control" type="text" placeholder="Tipo Identificación" required>
                    <label class="form-label" for="TIPO_ID">TIPO IDENTIFICACION</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>

                <div class="form-floating">
                    <input id="ABREVIACION" name="ABREVIACION" class="form-control" type="text" placeholder="Abreviación" required>
                    <label for="ABREVIACION" class="form-label">ABREVIACION</label>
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
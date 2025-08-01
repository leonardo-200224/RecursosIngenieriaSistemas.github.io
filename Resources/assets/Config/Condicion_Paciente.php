<div class="row d-flex justify-content-center tab-content">
    <div class="card col-md-12 tab-pane active show" role="tabpanel" id="Panel_Main">
        <div class="card-header">
            <h4><i class="fa fa-list-alt icon"></i> Lista Condición Paciente</h4>
            <a class="btn btn-primary btn-sm" onclick="frmCondicion_Paciente_onclick()"  data-toggle="tab" data-target="Panel_Form">
                <i class="fa fa-plus"></i>
            </a>
        </div>
        <div class="card-body">
            <?= get_component("Components.Table", array(
                "id" => "tbl_Condicion_Paciente",
                "columns" => array("#", "CONDICIÓN PACIENTE", "")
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
            <form method="post" onsubmit="DataCondicion_Paciente_onclick(event);" id="frmCondicion_Paciente" class="needs-validation" novalidate>
                <input type="hidden" id="id" name="id">
                <div class="form-floating mb-3">
                    <input required id="CONDICION_PACIENTE" name="CONDICION_PACIENTE" class="form-control" type="text" placeholder="Condición del Paciente">
                    <label class="form-label" for="CONDICION_PACIENTE">CONDICIÓN PACIENTE</label>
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
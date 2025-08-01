<div class="tab-content row d-flex justify-content-center">
    <div class="card tab-pane show active" role="tabpanel" id="Panel_Main" role="tabpanel">
        <div class="card-header">
            <h4><i class="fa fa-list-alt icon"></i> Lista Colaborador</h4>
            <a class="btn btn-primary btn-sm" data-toggle="tab" data-target="Panel_Form" onclick="frmColaborador_onclick()" >
                <i class="fa fa-plus"></i>
            </a>
        </div>
        <div class="card-body">
            <?= get_component("Components.Table", array(
                "id" => "tbl_Colaborador",
                "columns" => array("#", "Colaborador", "")
            )) ?>
        </div>
    </div>

    <div class="card tab-pane col-md-5" role="tabpanel" id="Panel_Form" role="tabpanel">
        <div class="card-header line-head">
            <h3 id="title"> <i class="fa fa-file icon"></i> Formulario</h3>
            <a class="btn btn-danger"  data-toggle="tab" data-target="Panel_Main">
                <i class="fa fa-close"></i></a>
        </div>
        <div class="card-body ">
            <form method="post" id="frmColaborador" class="needs-validation" novalidate onsubmit="DataColaborador_onclick(event);">
                <input type="hidden" id="id" name="id">
                <div class="form-floating mb-3">
                    <input required id="COLABORADOR" name="COLABORADOR" class="form-control" type="text" placeholder="Nombre Colaborador">
                    <label class="form-label" for="COLABORADOR">COLABORADOR</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
                <div class="form-floating">
                    <input required id="CODIGO_ASIGNADO" name="CODIGO_ASIGNADO" class="form-control" type="text" placeholder="Código Asignado">
                    <label class="form-label" for="CODIGO_ASIGNADO">CÓDIGO ASIGNADO</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
                <div class="d-grid gap-2 mt-3">
                    <div class="btn-group" role="group" aria-label="Basic example">
                        <button class="btn btn-primary" type="submit" id="btnAccion">Registrar</button>
                        <a class="btn btn-danger"  data-toggle="tab" data-target="Panel_Main" id="btnCancel">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
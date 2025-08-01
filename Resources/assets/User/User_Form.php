<div class="card tab-pane" id="Panel_Form" role="tabpanel">
    <div class="card-header line-head">
        <h3 class="title" id="title">Nuevo Usuario</h3>

        <a class="btn btn-danger btn-sm"  data-toggle="tab" data-target="Panel_Main">
            <i class="fa fa-close"></i></a>
    </div>
    <div class="card-body row">
        <div class="col-md-6">
            <form method="post" id="frmUsuario" class="needs-validation" onsubmit="DataUser_onclick(event)" novalidate>
                <input type="hidden" id="id" name="id">
                <div class="form-floating mb-3">
                    <input required id="user_name" class="form-control" type="text" name="user_name" placeholder="Nombre Usuario">
                    <label for="user_name">Nombre Usuario</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
                <div class="form-floating mb-3">
                    <input required id="user" class="form-control" type="text" name="user" placeholder="Usuario">
                    <label for="user">Usuario</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>

                <div class="row" id="claves_panel">
                    <div class="col-md-6  mb-3">
                        <div class="form-floating">
                            <input required id="pass" class="form-control" type="password" name="pass" placeholder="Contraseña">
                            <label for="clave">Contraseña</label>
                            <div class="invalid-feedback">
                                Campo Requerido!!.
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-floating">
                            <input required id="confirm_pass" class="form-control" type="password" name="confirm_pass" placeholder="Confirmar contraseña">
                            <label for="confirmar">Confirmar Contraseña</label>
                            <div class="invalid-feedback">
                                Campo Requerido!!.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group" id="estado_panel">
                    <label for="estado">Estado</label>
                    <div class="toggle-flip">
                        <label>
                            <input name="estado" id="estado" type="checkbox" checked><span class="flip-indecator" data-toggle-on="Activo" data-toggle-off="Inactivo"></span>
                        </label>
                    </div>
                </div>
                <div class="d-grid gap-2 mt-3">
                    <div class="btn-group btn-group-justified ">
                        <button class="btn btn-primary" type="submit" id="btnAccion">Registrar</button>
                        <a class="btn btn-danger"  data-toggle="tab" data-target="Panel_Main" id="btnCancel">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-md-6" id="permisos_panel">
            <h4 class="title text-center">Permisos</h4>
            <form method="post" id="frmPermisos" >
            </form>
        </div>
    </div>

</div>
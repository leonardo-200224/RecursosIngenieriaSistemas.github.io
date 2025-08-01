<div class="card tab-pane" id="Panel_Form" role="tabpanel">
    <div class="card-header">
        <h4 class="title" id="title"><i class="fa fa-quote-right icon"></i> Contenido Asignatura</h4>
        <div class="card-header-action">
            <a class="btn btn-danger btn-sm" data-toggle="tab" data-target="Panel_Main">
                <i class="fa fa-close"></i></a>
        </div>
    </div>
    <div class="card-body row">
        <div class="col-md-12">
            <div class="card-header">
                <h5><i class="fa fa-book icon"></i>Información Asignatura</h5>
            </div>
            <form method="post" id="frmAsig" class="needs-validation row" onsubmit="DataAsig_onclick (event)" novalidate>
                <input type="hidden" id="id" value="" name="id" >
                <input type="hidden" id="img_fk" value="" name="img_fk">
                <div class="d-flex justify-content-between">
                    <div class="col-md-7 px-3">
                        <div class="form-floating mb-3">
                            <input required id="NOMBRE_ASIG" class="form-control" type="text" name="NOMBRE_ASIG" placeholder="" oninput="txtnameOnchange()">
                            <label for="NOMBRE_ASIG">Nombre Asinatura</label>
                            <div class="invalid-feedback">
                                Campo Requerido!!.
                            </div>
                        </div>
                        <div class="form-floating mb-3">
                            <select required class="form-control" id="imgSelector" name="imgSelector" onchange="imgSelectOnChange()">
                                <option value="none">--seleccionar--</option>
                            </select>
                            <label for="img_fk">Imagen</label>
                            <div class="invalid-feedback">
                                Campo Requerido!!.
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="estado">Estado</label>
                            <div class="toggle-flip">
                                <label>
                                    <input name="estado" id="estado" type="checkbox" checked><span class="flip-indecator" data-toggle-on="Visible" data-toggle-off="No Visible"></span>
                                </label>
                            </div>
                        </div>
                        <div class="d-grid gap-2 mt-3">
                            <div class="btn-group btn-group-justified ">
                                <button class="btn btn-primary" type="submit" id="btnAccion">Aceptar</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <img src="https://img.freepik.com/foto-gratis/fondo-abstracto-textura_1258-30581.jpg?t=st=1731263876~exp=1731267476~hmac=8e49f1ae7cc0865137c4126efd0b138438ca56121d6ad0a86424067f44928b1d&w=740" class="card-img-top subject-img" id="ImgSelection" alt="imagenBG">
                            <div class="card-body text-center">
                                <h5 class="card-title" id="asig_name">Asignatura</h5>
                                <a class="btn btn-primary">Ver Recursos</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>

        <div class="col-md-12" id="frmProgram">
            <div class="card-header">
                <h5><i class="fa fa-terminal icon"></i>Programas/Simuladores</h5>
                <div class="card-header-action">
                    <a class="btn btn-primary btn-sm" onclick="addFrmProgram()">
                        <i class="fa fa-plus"></i>
                    </a>
                </div>
            </div>    
        </div>

        <div class="col-md-12" id="frmInst">
            <div class="card-header">
                <h5><i class="fa fa-file-video-o icon"></i>Instrucciones</h5>
                <div class="card-header-action">
                    <a class="btn btn-primary btn-sm" onclick="addFrmInst()">
                        <i class="fa fa-plus"></i>
                    </a>
                </div>
            </div>    
        </div>

        <div class="col-md-12" id="frmDoc">
            <div class="card-header">
                <h5><i class="fa fa-file-text-o icon"></i>Documentos/Artículos</h5>
                <div class="card-header-action">
                    <a class="btn btn-primary btn-sm" onclick="addFrmDoc()">
                        <i class="fa fa-plus"></i>
                    </a>
                </div>
            </div>    
        </div>
    </div>

</div>
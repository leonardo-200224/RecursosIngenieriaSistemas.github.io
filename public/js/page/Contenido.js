const tbl_asig = createDataTable('#tbl_asig'
    , base_url + "/Configuraciones/Asignaturas/listDataTable",
    [{ 'data': 'id' },
    { 'data': 'NOMBRE_ASIG' },
    { 'data': 'Estado' },
    { 'data': 'acciones' }]
);

function cleanForm(){
    frmAsig.reset();
    frmDoc.innerHTML=`<div class="card-header">
                <h5><i class="fa fa-file-text-o icon"></i>Documentos/Artículos</h5>
                <div class="card-header-action">
                    <a class="btn btn-primary btn-sm" onclick="addFrmDoc()">
                        <i class="fa fa-plus"></i>
                    </a>
                </div>
            </div>`;
    frmProgram.innerHTML=`<div class="card-header">
                <h5><i class="fa fa-terminal icon"></i>Programas/Simuladores</h5>
                <div class="card-header-action">
                    <a class="btn btn-primary btn-sm" onclick="addFrmProgram()">
                        <i class="fa fa-plus"></i>
                    </a>
                </div>
            </div>`;
    frmInst.innerHTML=`<div class="card-header">
                <h5><i class="fa fa-file-video-o icon"></i>Instrucciones</h5>
                <div class="card-header-action">
                    <a class="btn btn-primary btn-sm" onclick="addFrmInst()">
                        <i class="fa fa-plus"></i>
                    </a>
                </div>
            </div> `;

}

function addFrmProgram(nombre="",enlace="",idprog="", add=true){
    if(id.value==""){
        alertas(`Oops, registre la información de la asignatura`, "warning");
    }else{
        formHTML  = `
        <form method="post" class="needs-validation row px-3" onsubmit="DataProgram_onclick(event)" novalidate>
            <input type="hidden" name="id_asig" value="${id.value}">
            <input type="hidden" name="id_prog" value="${idprog}">
            <div class="col-md-4  mb-3">
                <div class="form-floating">
                    <input value="${nombre}" required class="form-control" type="text" name="nombre" placeholder="">
                    <label for="clave">Nombre Programa</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input value="${enlace}" required class="form-control" type="text" name="enlace" placeholder="">
                    <label for="confirmar">Enlace</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
            </div>
            <div class="col-md-1 d-flex">
                <div class="btn-group  align-items-center" role="group" aria-label="btn Group">
                    <button name="btn_add" class="btn btn-primary fa fa-plus ${add?"":"d-none"}" type="submit" id="btnAccion"></button>
                    <button name="btn_edit" class="btn-sm btn btn-warning ${!add?"":"d-none"}" type="button" onclick="btnEditarProg_onclick(form);"><i class="fa fa-pencil"></i></button>
                    <button name="btn_delete" class="btn btn-danger btn-sm ${!add?"":"d-none"}" type="button" onclick="btnEliminarProg_onclick(form);"><i class="fa fa-trash"></i></button>
                </div>
            </div>
        </form>
        `;
        frmProgram.insertAdjacentHTML('beforeend', formHTML);
    }
}

function addFrmInst(nombre="",enlace="",idInst="",add=true){
    if(id.value==""){
        alertas(`Oops, registre la información de la asignatura`, "warning");
    }else{
        
        formHTML  = `
        <form method="post" class="needs-validation row px-3" onsubmit="DataInst_onclick(event)" novalidate>
            <input type="hidden" name="id_asig" value="${id.value}">
            <input type="hidden" name="id_inst" value="${idInst}">
            <div class="col-md-4  mb-3">
                <div class="form-floating">
                    <input value="${nombre}" required class="form-control" type="text" name="nombre" placeholder="">
                    <label for="clave">Nombre Instrucción</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-floating">
                    <input value="${enlace}" required class="form-control" type="text" name="enlace" placeholder="">
                    <label for="confirmar">Enlace</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
            </div>
            <div class="col-md-1 d-flex">
                <div class="btn-group  align-items-center" role="group" aria-label="btn Group">
                    <button name="btn_add" class="btn btn-primary fa fa-plus ${add?"":"d-none"}" type="submit" id="btnAccion"></button>
                    <button name="btn_edit" class="btn-sm btn btn-warning  ${!add?"":"d-none"}" type="button" onclick="btnEditarInst_onclick(form);"><i class="fa fa-pencil"></i></button>
                    <button name="btn_delete" class="btn btn-danger btn-sm  ${!add?"":"d-none"}" type="button" onclick="btnEliminarInst_onclick(form);"><i class="fa fa-trash"></i></button>
                </div>
            </div>
        </form>
        `;
        frmInst.insertAdjacentHTML('beforeend', formHTML);
    }
}

function addFrmDoc(nombre="",enlace="",idDoc="", icon="",add=true){
    if(id.value==""){
        alertas(`Oops, registre la información de la asignatura`, "warning");
    }else{
        
        formHTML  = `
        <form method="post" class="needs-validation row px-3" onsubmit="DataDoc_onclick(event)" novalidate>
            <input type="hidden" name="id_asig" value="${id.value}">
            <input type="hidden" name="id_doc" value="${idDoc}">
            <div class="col-md-3  mb-3">
                <div class="form-floating">
                    <input value="${nombre}" required class="form-control" type="text" name="nombre" placeholder="">
                    <label for="clave">Nombre Documentación</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="form-floating">
                    <input value="${enlace}" required class="form-control" type="text" name="enlace" placeholder="">
                    <label for="confirmar">Enlace</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="form-floating">
                    <input value="${icon}" required class="form-control" type="text" name="icon" placeholder="">
                    <label for="confirmar">Icono</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
            </div>
            <div class="col-md-1 d-flex">
                <div class="btn-group  align-items-center" role="group" aria-label="btn Group">
                    <button name="btn_add" class="btn btn-primary fa fa-plus ${add?"":"d-none"}" type="submit" id="btnAccion"></button>
                    <button name="btn_edit" class="btn-sm btn btn-warning  ${!add?"":"d-none"}" type="button" onclick="btnEditarDoc_onclick(form);"><i class="fa fa-pencil"></i></button>
                    <button name="btn_delete" class="btn btn-danger btn-sm  ${!add?"":"d-none"}" type="button" onclick="btnEliminarDoc_onclick(form);"><i class="fa fa-trash"></i></button>
                </div>
            </div>
        </form>
        `;
        frmDoc.insertAdjacentHTML('beforeend', formHTML);
    }
}

function addOptionControllmg() {
    url = base_url + "/Img/list";
    
    http.setUrl(url)
        .setMethod("GET")
        .send()
        .then(function (value) {
            
            value = JSON.parse(value);
            if (value.status == "ok") {
                data = value.data;

                data.forEach(item => {
                    var option = document.createElement("option");
                    option.text = item.id;
                    option.value = item.ENLACE;
                    imgSelector.add(option);
                });

            } else {
                alertas(`Oops, ${value.msg}`, "warning");
                console.log(value.msg);
            }
        });
}

function imgSelectOnChange() {

    var option = imgSelector.options[imgSelector.selectedIndex]; //Te regresa un arrego con todos los options de tu select
    if (option.value != "none") {
        img = option.value;
    } else {
        img = "https://img.freepik.com/foto-gratis/fondo-abstracto-textura_1258-30581.jpg?t=st=1731263876~exp=1731267476~hmac=8e49f1ae7cc0865137c4126efd0b138438ca56121d6ad0a86424067f44928b1d&w=740";
    }
    img_fk.value = option.text;
    ImgSelection.src = img;

}

function txtnameOnchange(){
    
    asig_name.textContent  = NOMBRE_ASIG.value;
}


function frmAsig_onclick() {
    animation_load();
    
    cleanForm();
    addOptionControllmg();
    remove_animation_load();
}

function btnEditarAsig_onclick(id_asig) {
    cleanForm();
    animation_load();
    addOptionControllmg();
    show_tap_panel("Panel_Form");
    url = base_url + "/Configuraciones/Contenido/"+id_asig;
    http.setUrl(url)
        .setMethod("GET")
        .send()
        .then(function (value) {
            remove_animation_load();
            value = JSON.parse(value);
            if (value.status == "ok") {
                data = value.data;
                
                id.value= data.id;
                NOMBRE_ASIG.value = data.NOMBRE_ASIG;
                estado.checked= data.Estado ==2;
                imgSelector.value=data.enlace;
                
                imgSelectOnChange();
                txtnameOnchange();
                
                data.doc.forEach(item => {
                    addFrmDoc(nombre=item.NOMBRE,enlace=item.ENLACE,idDoc=item.id,icon=item.ICON,add=false);
                });
                
                data.inst.forEach(item => {
                    addFrmInst(nombre=item.NOMBRE,enlace=item.ENLACE,idInst=item.id,add=false);
                });
                
                data.prog.forEach(item => {
                    addFrmProgram(nombre=item.NOMBRE,enlace=item.ENLACE,idprog=item.id,add=false);
                });
            } else {
                alertas(`Oops, ${value.msg}`, "warning");
                console.log(value.msg);
            }
        });
        
}

function btnEliminarAsig_onclick(id) {
    confirmationAlert("Desea eliminar la asignatura?", "Se eliminará todos los reistros relacionados", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Asignaturas/" + id + "/delete";
            http.setUrl(url)
                .setMethod("DELETE")
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas("asignatura Eliminado Correctamente!!", "success");
                        tbl_asig.ajax.reload();
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });

        }
    });
}

function DataAsig_onclick(e) {
    if (frmAsig.checkValidity() && imgSelector.value != "none") {

        if (id.value == "") {
            save_asig_data();
        } else {
            edit_asig_data();
        }
    } else {
        alertas("Hay campos obligatorios!", 'warning');
    }
}

function save_asig_data(){
    confirmationAlert("Desea Guardar la información?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Asignaturas/registrar";
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(frmAsig))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    
                    if (value.code == 200) {
                        alertas(value.msg, value.icon);
                        tbl_asig.ajax.reload();
                        id.value=value.id;
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

function DataProgram_onclick(e){
    e.preventDefault();
    frm = e.target;
    frm.classList.add('was-validated');
    
    idProg = frm.querySelector("input[name=id_prog]");
    btn_addProg = frm.querySelector("button[name=btn_add]");
    btn_editProg = frm.querySelector("button[name=btn_edit]");
    btn_deleteProg = frm.querySelector("button[name=btn_delete]");

    if(frm.checkValidity()){
        confirmationAlert("Desea Guardar la información?", "", "info").then((result) => {
            if (result.isConfirmed) {
                animation_load();
                url = base_url + "/Configuraciones/Programas/registrar";
                http.setUrl(url)
                    .setMethod("POST")
                    .setBody(new FormData(frm))
                    .send()
                    .then(function (value) {
                        remove_animation_load();
                        value = JSON.parse(value);
                        
                        if (value.code == 200) {
                            alertas(value.msg, value.icon);
                            idProg.value= value.id
                            
                            btn_addProg.classList.add('d-none');
                            btn_editProg.classList.remove('d-none');
                            btn_deleteProg.classList.remove('d-none');                         
                        } else {
                            alertas(`Oops, ${value.msg}`, value.icon);
                            console.log(value.msg);
                        }
                    });
            }
        });
    }
}

function btnEditarProg_onclick(frm){
    idProg = frm.querySelector("input[name=id_prog]");
    
    confirmationAlert("Desea editar la información?", "", "info").then((result) => {
        if (result.isConfirmed) {
            url = base_url + "/Configuraciones/Programas/" + idProg.value + "/edit";
            animation_load();
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(frm))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas(value.msg, value.icon);
                        
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

function btnEliminarProg_onclick(frm){
    idProg = frm.querySelector("input[name=id_prog]");

    confirmationAlert("Desea eliminar el programa?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Programas/" + idProg.value + "/delete";
            http.setUrl(url)
                .setMethod("DELETE")
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas("asignatura Eliminado Correctamente!!", "success");
                        frm.remove();
                        tbl_asig.ajax.reload();
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });

        }
    });
}

function DataInst_onclick(e){
    e.preventDefault();
    frm = e.target;
    frm.classList.add('was-validated');
    
    idInst = frm.querySelector("input[name=id_inst]");
    btn_addProg = frm.querySelector("button[name=btn_add]");
    btn_editProg = frm.querySelector("button[name=btn_edit]");
    btn_deleteProg = frm.querySelector("button[name=btn_delete]");

    if(frm.checkValidity()){
        confirmationAlert("Desea Guardar la información?", "", "info").then((result) => {
            if (result.isConfirmed) {
                animation_load();
                url = base_url + "/Configuraciones/Instrucciones/registrar";
                http.setUrl(url)
                    .setMethod("POST")
                    .setBody(new FormData(frm))
                    .send()
                    .then(function (value) {
                        remove_animation_load();
                        value = JSON.parse(value);
                        
                        if (value.code == 200) {
                            alertas(value.msg, value.icon);
                            idInst.value= value.id
                            
                            btn_addProg.classList.add('d-none');
                            btn_editProg.classList.remove('d-none');
                            btn_deleteProg.classList.remove('d-none');                         
                        } else {
                            alertas(`Oops, ${value.msg}`, value.icon);
                            console.log(value.msg);
                        }
                    });
            }
        });
    }
}

function btnEditarInst_onclick(frm){
    idInst = frm.querySelector("input[name=id_inst]");
    
    confirmationAlert("Desea editar la información?", "", "info").then((result) => {
        if (result.isConfirmed) {
            url = base_url + "/Configuraciones/Instrucciones/" + idInst.value + "/edit";
            animation_load();
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(frm))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas(value.msg, value.icon);
                        
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

function btnEliminarInst_onclick(frm){
    idInst = frm.querySelector("input[name=id_inst]");

    confirmationAlert("Desea eliminar el programa?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Instrucciones/" + idInst.value + "/delete";
            http.setUrl(url)
                .setMethod("DELETE")
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas("asignatura Eliminado Correctamente!!", "success");
                        frm.remove();
                        tbl_asig.ajax.reload();
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });

        }
    });
}

function DataDoc_onclick(e){
    e.preventDefault();
    frm = e.target;
    frm.classList.add('was-validated');
    
    idDoc = frm.querySelector("input[name=id_doc]");
    btn_addProg = frm.querySelector("button[name=btn_add]");
    btn_editProg = frm.querySelector("button[name=btn_edit]");
    btn_deleteProg = frm.querySelector("button[name=btn_delete]");

    if(frm.checkValidity()){
        confirmationAlert("Desea Guardar la información?", "", "info").then((result) => {
            if (result.isConfirmed) {
                animation_load();
                url = base_url + "/Configuraciones/Documentacion/registrar";
                http.setUrl(url)
                    .setMethod("POST")
                    .setBody(new FormData(frm))
                    .send()
                    .then(function (value) {
                        remove_animation_load();
                        value = JSON.parse(value);
                        
                        if (value.code == 200) {
                            alertas(value.msg, value.icon);
                            idDoc.value= value.id
                            
                            btn_addProg.classList.add('d-none');
                            btn_editProg.classList.remove('d-none');
                            btn_deleteProg.classList.remove('d-none');                         
                        } else {
                            alertas(`Oops, ${value.msg}`, value.icon);
                            console.log(value.msg);
                        }
                    });
            }
        });
    }
}

function btnEditarDoc_onclick(frm){
    idDoc = frm.querySelector("input[name=id_doc]");
    
    confirmationAlert("Desea editar la información?", "", "info").then((result) => {
        if (result.isConfirmed) {
            url = base_url + "/Configuraciones/Documentacion/" + idDoc.value + "/edit";
            animation_load();
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(frm))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas(value.msg, value.icon);
                        
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

function btnEliminarDoc_onclick(frm){
    idDoc = frm.querySelector("input[name=id_doc]");

    confirmationAlert("Desea eliminar el programa?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Documentacion/" + idDoc.value + "/delete";
            http.setUrl(url)
                .setMethod("DELETE")
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas("asignatura Eliminado Correctamente!!", "success");
                        frm.remove();
                        tbl_asig.ajax.reload();
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });

        }
    });
}

function  edit_asig_data(){
    confirmationAlert("Desea editar la información?", "", "info").then((result) => {
        if (result.isConfirmed) {
            url = base_url + "/Configuraciones/Asignaturas/" + id.value + "/edit";
            animation_load();
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(frmAsig))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas(value.msg, value.icon);
                        tbl_asig.ajax.reload();
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

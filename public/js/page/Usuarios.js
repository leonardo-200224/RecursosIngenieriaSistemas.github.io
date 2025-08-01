

const user_form = document.getElementById("user");
const user_name_form = document.getElementById("user_name");
const pass_form = document.getElementById("pass");
const confirm_pass_form = document.getElementById("confirm_pass");
const estado_form = document.getElementById("estado");

const claves_panel = document.getElementById("claves_panel");
const permisos_panel = document.getElementById("permisos_panel");
const estado_panel = document.getElementById("estado_panel");

const form_user = document.getElementById("frmUsuario");
const form_permisos = document.getElementById("frmPermisos");

const tbl_users = createDataTable('#tbl_Users'
    , base_url + "/Configuraciones/Usuarios/list_users",
    [{ 'data': 'id' },
    { 'data': 'nombre' },
    { 'data': 'Usuario' },
    { 'data': 'Estado' },
    { 'data': 'acciones' }]
);

function frmUsuario_onclick() {
    title_form.innerHTML = "<i class='fa fa-user-plus icon' ></i>Nuevo Usuario";
    btn_submit_form.textContent = "Registrar";

    claves_panel.classList.remove("d-none");
    permisos_panel.classList.remove("d-none");
    estado_panel.classList.remove("d-none");
    user_form.disabled = false;

    form_user.reset();
    form_permisos.reset();
    id_form.value = "";
    setRolesComponents();
}

function btnPassFormn_onclick(id) {
    title_form.innerHTML = "<i class='fa fa-key icon' ></i>Cambiar Contraseña";
    id_form.value = id;
    user_form.disabled = true;
    btn_submit_form.textContent = "Cambiar Contraseña";

    claves_panel.classList.remove("d-none");
    permisos_panel.classList.add("d-none");
    estado_panel.classList.add("d-none");

    form_user.reset();
    form_permisos.reset();
    set_user_data(id);
    show_tap_panel("Panel_Form");
}

function btnReingresarUser_onclick(id) {
    confirmationAlert("Desea reingresar el usuario?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Usuarios/" + id + "/reingresar";

            http.setUrl(url)
                .setMethod("POST")
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas("Usuario Reingresado Correctamente!!", "success");
                        tbl_users.ajax.reload();
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

function btnEliminarUser_onclick(id) {

    confirmationAlert("Desea eliminar el usuario?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Usuarios/" + id + "/delete";
            http.setUrl(url)
            .setMethod("DELETE")
            .send()
            .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas("Usuario Eliminado Correctamente!!", "success");
                        tbl_users.ajax.reload();
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });

        }
    });
}

function btnEditarUser_onclick(id) {
    title_form.innerHTML = "<i class='fa fa-tasks icon' ></i> Detalles Usuario";
    btn_submit_form.textContent = "Editar";
    form_user.reset();
    form_permisos.reset();
    user_form.disabled = false;

    claves_panel.classList.add("d-none");
    
    pass_form.value=0;
    confirm_pass_form.value=0;

    permisos_panel.classList.remove("d-none");
    estado_panel.classList.remove("d-none");

    set_user_data(id);

    show_tap_panel("Panel_Form");
}

function DataUser_onclick(e) {
    
    if (confirm_pass_form.value != pass_form.value && !claves_panel.classList.contains("d-none")) {
        alertas('Contraseñas No Coinciden', 'warning');
    } else if (form_user.checkValidity()) {
        
        switch (btn_submit_form.textContent) {
            case "Registrar":
                save_user_data();
                break;
            case "Editar":
                edit_user_data();
                break;
            case "Cambiar Contraseña":
                edit_user_pass();
                break;
            default:
                alertas('Error en el componente submit', 'warning');
        }
    }
}

function save_user_data() {
    confirmationAlert("Desea Guardar la información?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Usuarios/registrar";
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(form_user))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.code == 200) {
                        alertas(value.msg, value.icon);
                        form_user.reset();
                        registrar_permisos(value.data["id"]);
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

function edit_user_data() {

    confirmationAlert("Desea editar la información?", "", "info").then((result) => {
        if (result.isConfirmed) {
            url = base_url + "/Configuraciones/Usuarios/" + id_form.value + "/edit";
            animation_load();
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(form_user))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        alertas(value.msg, value.icon);
                        registrar_permisos(id_form.value);
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });
        }
    });
}

function edit_user_pass() {

    confirmationAlert("Desea editar la contraseña?", "", "info").then((result) => {
        if (result.isConfirmed) {
            animation_load();
            url = base_url + "/Configuraciones/Usuarios/" + id_form.value + "/edit/password";
            http.setUrl(url)
                .setMethod("POST")
                .setBody(new FormData(form_user))
                .send()
                .then(function (value) {
                    remove_animation_load();
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        form_user.reset();
                        tbl_users.ajax.reload();
                        btn_cancel_form.click();
                        alertas(value.msg, value.icon);
                    } else {
                        alertas(`Oops, ${value.msg}`, value.icon);
                        console.log(value.msg);
                    }
                });

        }
    });
}

function setRolesComponents() {

    url = base_url + "/Configuraciones/Usuarios/list_permisos";
    http.setUrl(url)
        .setMethod("POST")
        .send()
        .then(function (value) {
            form_permisos.innerHTML = value;
        });
}

function setRolesComponents_by_id(id) {

    url = base_url + "/Configuraciones/Usuarios/" + id + "/permisos";
    http.setUrl(url)
        .setMethod("POST")
        .setBody()
        .send()
        .then(function (value) {
            form_permisos.innerHTML = value;
        });
}

function registrar_permisos(id) {

    url = base_url + "/Configuraciones/Usuarios/" + id + "/registrar/permiso";
    http.setUrl(url)
        .setMethod("POST")
        .setBody(new FormData(form_permisos))
        .send()
        .then(function (value) {
            value = JSON.parse(value);

            console.log(value);
            if (value.status == "ok") {

                tbl_users.ajax.reload();
                btn_cancel_form.click();
            } else {
                alertas(`Oops, ${value.msg}`, value.icon);
                console.log(value.msg);
            }
        });



}

function set_user_data(id) {
    url = base_url + "/Configuraciones/Usuarios/" + id;
    http.setUrl(url)
        .setMethod("POST")
        .send()
        .then(function (value) {
            value = JSON.parse(value);
            if (value.status == "ok") {
                res = value.data;
                id_form.value = res.id;
                user_name_form.value= res.nombre;
                user_form.value = res.Usuario;
                estado_form.checked = true;
                setRolesComponents_by_id(res.id);
            } else {
                alertas(`Oops, ${value.msg}`, value.icon);
                console.log(value.msg);
            }
        });
}

function cambiar_pass_onclick(e) {
    
    if (confirm_pass_form.value != pass_form.value) {
        alertas('Contraseñas No Coinciden', 'warning');
    } else if (form_user.checkValidity()){
        edit_user_pass();
    }

}
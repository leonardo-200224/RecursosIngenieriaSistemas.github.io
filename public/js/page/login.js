if (window.location.pathname=="/"){
    let  frm = document.getElementById("login-form"),
    form_user = document.getElementById("formulario_registro");

    function frmLogin(e) {

        if(frm.checkValidity()){
            animation_load();
            
            http.setUrl(base_url + "Login/auth")
                .setMethod("POST")
                .setBody(new FormData(frm))
                .send()            
                .then(function (value) {
                    
                    value = JSON.parse(value);
                    if (value.status == "ok") {
                        window.location = base_url + "home";
                    } else {
                        remove_animation_load();
                        frm.querySelector(".output-status").innerHTML=`<div class="alert alert-danger output-status"><i class="icon fa-solid fa-circle-exclamation"></i> ${value.msg}</div>`;
                    }
                });
        }
    }
   
    function frmRegistro(e) {
        
        if(form_user.checkValidity()){
            
            if (confirm_pass.value != pass.value) {
                alertas('Contraseñas No Coinciden', 'warning');
            } else{

                confirmationAlert("Desea Guardar la información?", "", "info").then((result) => {
                    if (result.isConfirmed) {
                        animation_load();
                        http.setUrl(base_url + "/Configuraciones/Usuarios/registrar")
                            .setMethod("POST")
                            .setBody(new FormData(form_user))
                            .send()
                            .then(function (value) {
                                remove_animation_load();
                                value = JSON.parse(value);
                                
                                if (value.code == 200) {
                                    alertas(value.msg, value.icon,"Su usuario este pendiente por activar!");
                                    form_user.reset();
                                } else {
                                    alertas(`Oops, ${value.msg}`, value.icon);
                                    console.log(value.msg);
                                }
                            });
                        
                    }
                });
            }
            
        }
    }


    //Ejecutando funciones
    document.getElementById("btn__iniciar-sesion").addEventListener("click", iniciarSesion);
    document.getElementById("btn__registrarse").addEventListener("click", register);
    window.addEventListener("resize", anchoPage);

    //Declarando variables
    var formulario_login = document.querySelector(".formulario__login");
    var formulario_register = document.querySelector(".formulario__register");
    var contenedor_login_register = document.querySelector(".contenedor__login-register");
    var caja_trasera_login = document.querySelector(".caja__trasera-login");
    var caja_trasera_register = document.querySelector(".caja__trasera-register");

        //FUNCIONES

    function anchoPage(){

        if (window.innerWidth > 850){
            caja_trasera_register.style.display = "block";
            caja_trasera_login.style.display = "block";
        }else{
            caja_trasera_register.style.display = "block";
            caja_trasera_register.style.opacity = "1";
            caja_trasera_login.style.display = "none";
            formulario_login.style.display = "block";
            contenedor_login_register.style.left = "0px";
            formulario_register.style.display = "none";   
        }
    }

    anchoPage();


        function iniciarSesion(){
            if (window.innerWidth > 850){
                formulario_login.style.display = "block";
                contenedor_login_register.style.left = "10px";
                formulario_register.style.display = "none";
                caja_trasera_register.style.opacity = "1";
                caja_trasera_login.style.opacity = "0";
            }else{
                formulario_login.style.display = "block";
                contenedor_login_register.style.left = "0px";
                formulario_register.style.display = "none";
                caja_trasera_register.style.display = "block";
                caja_trasera_login.style.display = "none";
            }
        }

        function register(){
            if (window.innerWidth > 850){
                formulario_register.style.display = "block";
                contenedor_login_register.style.left = "410px";
                formulario_login.style.display = "none";
                caja_trasera_register.style.opacity = "0";
                caja_trasera_login.style.opacity = "1";
            }else{
                formulario_register.style.display = "block";
                contenedor_login_register.style.left = "0px";
                formulario_login.style.display = "none";
                caja_trasera_register.style.display = "none";
                caja_trasera_login.style.display = "block";
                caja_trasera_login.style.opacity = "1";
            }
    }
}

<?=startSection()?>

<link rel="stylesheet" href="<?=resource("css/login.css")?>">

<?=endSection("Components.header","header",array("title" => "MagtimusPro - LOGIN", "class" => "body_login"))?>

<main class="main_login">
        <div class="contenedor__todo">
            <div class="caja__trasera">
                <div class="caja__trasera-login">
                    <h3>¿Ya tienes una cuenta?</h3>
                    <p>Inicia sesión para entrar en la página</p>
                    <button id="btn__iniciar-sesion">Iniciar Sesión</button>
                </div>
                <div class="caja__trasera-register">
                    <h3>¿Aún no tienes una cuenta?</h3>
                    <p>Regístrate para que puedas iniciar sesión</p>
                    <button id="btn__registrarse">Regístrarse</button>
                </div>
               
            </div>

            <!--Formulario de Login y registro-->
            <div class="contenedor__login-register">
                <!--Login-->
                <form class="formulario__login needs-validation"  onsubmit="frmLogin(event)" id="login-form" novalidate>
                    <h2>Iniciar Sesión</h2>
                    <div class="form-floating mb-1">
                      <input type="text" class="form-control" id="user_login" name="user_login" placeholder="Usuario" required>
                      <label for="user">Usuario</label>
                      <div class="invalid-feedback">
                        Campo Requerido!!.
                      </div>
                    </div>

                    <div class="form-floating mb-1">
                      <input type="password" class="form-control" id="pass_login" name="pass_login" placeholder="Contraseña" required>
                      <label for="pass">Contraseña</label>
                      <div class="invalid-feedback">
                        Campo Requerido!!.
                      </div>
                    </div>
                    <button>Entrar</button>

                    <div class="output-status"></div>               
                  

                </form>

                <!--Register-->
                <form onsubmit="frmRegistro(event)" class="formulario__register needs-validation" id="formulario_registro" novalidate>
                    <h2>Regístrarse</h2>
                    <input type="hidden" name="estado" id="estado" value="off">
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
                <div class="form-floating mb-3">
                    <input required id="pass" class="form-control" type="password" name="pass" placeholder="Contraseña">
                    <label for="clave">Contraseña</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
                <div class="form-floating  mb-3">
                    <input required id="confirm_pass" class="form-control" type="password" name="confirm_pass" placeholder="Confirmar contraseña">
                    <label for="confirmar">Confirmar Contraseña</label>
                    <div class="invalid-feedback">
                        Campo Requerido!!.
                    </div>
                </div>
                
                    <button>Regístrarse</button>
                    <div class="output-status"></div>
                  </form>
            </div>
          </div>
</main>

<?= startSection()?>

<script src="<?= resource("js/page/login.js") ?>"></script>

<?=endSection("Components.footer","footer")?>

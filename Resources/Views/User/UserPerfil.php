<?= startSection() ?>
<div class="card card-primary">

    <div class="card-header">
        <h4 class="card-title">Mi Perfil</h4>
    </div>

    <div class="card-body">

        <div class="row">
            <div class="info col-12 m-2">
                <h5>Usuario: <?= isset($user) ? $user : "-" ?></h5>
            </div>
            <div class="m-2 col-md-3 permisos">
                <h6>Mis Permisos</h6>
                <div class="list-group">
                    <?php foreach ($permisos as $permiso) : ?>

                        <a href="#" class="list-group-item list-group-item-action list-group-item-secondary"><?= $permiso ?></a>

                    <?php endforeach; ?>
                </div>
            </div>
            <div class="form-pass m-3 col-md-4">
                <h6>Restaurar Contraseña</h6>
                <form method="POST" id="frmUsuario" class="needs-validation" onsubmit="cambiar_pass_onclick(event)" novalidate>
                    <input type="hidden" id="id" name="id" value="<?= isset($id) ? $id : "-" ?>">

                    <div class="form-floating mb-3">
                        <input required id="pass" name="pass" class="form-control" type="password" placeholder="Contraseña...">
                        <label for="usuario">Contraseña</label>
                        <div class="invalid-feedback">
                            Campo Requerido!!.
                        </div>
                    </div>
                    <div class="form-floating mb-3">
                        <input required id="confirm_pass" name="confirm_pass" class="form-control" type="password" placeholder="Confirmar Contraseña...">
                        <label for="usuario">Confirmar Contraseña</label>
                        <div class="invalid-feedback">
                            Campo Requerido!!.
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-block" tabindex="4">
                            Aceptar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<?php
$content_body = endSection(
    "Components.Panel",
    "card_body",
    array(
        "page_title" => "Perfil",
        "icon" => "fa-solid fa-user",
        "breadcrumb" => array("Configuración", "Usuarios", "Perfil")
    )
); ?>

<?= get_component("Components.body", compact("content_body")) ?>
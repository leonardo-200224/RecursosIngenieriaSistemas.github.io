


<?php
use Lib\Routes;
use app\Controllers\LoginController;
use app\Controllers\HomeController;
use app\Controllers\ConfigController;
use app\Controllers\UserController;
use app\Controllers\ContenidoController;
use app\Controllers\AsignaturasController;
use app\Controllers\ImgbgController;
use app\Controllers\InstruccionesController;
use app\Controllers\ProgramasController;
use app\Controllers\DocumentacionController;


/*-- LOGIN ROUTES--*/
Routes::controller(LoginController::class)->group(function () {
    //VIEW
    Routes::get("/","index")->name("login.view");
    //VALIDAR USER LOGIN
    Routes::post("/Login/auth","auth")->name("login.auth");
    //EXIT SESSION
    Routes::get("/Login/exit_session","exit_session")->name("login.exit");
});

/*-- HOME ROUTES--*/
Routes::controller(HomeController::class)->group(function () {
    //VIEW
    Routes::get("/home","index")->name("home.index");
    //VIEW
    Routes::get("/Asignatura/:id","view_asig")->name("contenido.asig");
});

/*-- CONFIG ROUTES--*/
Routes::controller(ConfigController::class)->group(function () {
    //VIEW
    Routes::get("/Configuraciones","index")->name("config.index");
});


/*-- USERS ROUTES--*/
Routes::controller(UserController::class)->group(function () {
    //VIEW
    Routes::get("/Configuraciones/Usuarios","index")->name("User.index");
    //VIEW USER DATA
    Routes::get("/Configuraciones/Usuarios/Perfil","goto_perfil")->name("User.perfil");
    //Routes::get("/Configuraciones/Usuarios","index")->name("User.data");
    //LIST USER
    Routes::get("/Configuraciones/Usuarios/list_users","list_users")->name("User.list_users");
    //LIST PERMISOS
    Routes::post("/Configuraciones/Usuarios/list_permisos","list_permisos")->name("User.list_permisos");
    //ADD USER
    Routes::post("/Configuraciones/Usuarios/registrar","registrar_user")->name("User.save");
    //ADD PERMISOS
    Routes::post("/Configuraciones/Usuarios/:id/registrar/permiso","registrar_permiso")->name("User.save.permiso");
    //ACTIVAT USER
    Routes::post("/Configuraciones/Usuarios/:id/reingresar","reingresar_user")->name("User.reingresar");
    //EDIT USER
    Routes::post("/Configuraciones/Usuarios/:id/edit","edit_user")->name("User.edit");
    //EDIT PASS
    Routes::post("/Configuraciones/Usuarios/:id/edit/password","edit_user_password")->name("User.edit.password");
    //DELETE USER
    Routes::delete("/Configuraciones/Usuarios/:id/delete","delete_user")->name("User.delete");
    //GET USER INFO
    Routes::post("/Configuraciones/Usuarios/:id","get_user")->name("User.id");
    //GET PERMISOS USER
    Routes::post("/Configuraciones/Usuarios/:id/permisos","get_user_permisos")->name("User.id.permisos");
});

/*-- Contenido ROUTES--*/
Routes::controller(ContenidoController::class)->group(function () {
    //VIEW
    Routes::get("/Configuraciones/Contenido","index")->name("contenido.index");

    //GET INFO
    Routes::get("/Configuraciones/Contenido/:id","getAllDataAsig")->name("contenido.id");
});

/*-- img ROUTES--*/
Routes::controller(ImgbgController::class)->group(function () {
    //VIEW
    Routes::get("/Img/list","list_img")->name("Img.list");
});

/*-- ASIGNATURAS ROUTES--*/
Routes::controller(AsignaturasController::class)->group(function () {
    //VIEW
    Routes::get("/Configuraciones/Asignaturas/list","list")->name("asig.list");
    //VIEW
    Routes::get("/Configuraciones/Asignaturas/listDataTable","list_asig")->name("asig.listTbl");
    //DELETE 
    Routes::delete("/Configuraciones/Asignaturas/:id/delete","delete_asig")->name("asig.delete");
    //ADD
    Routes::post("/Configuraciones/Asignaturas/registrar","registrar_asig")->name("asig.save");
    //GET INFO
    Routes::post("/Configuraciones/Asignaturas/:id","get_asig_by_id")->name("asig.id");
    //USER
    Routes::post("/Configuraciones/Asignaturas/:id/edit","edit_asig")->name("asig.edit");
});

/*-- Programas ROUTES--*/
Routes::controller(ProgramasController::class)->group(function () {
    //VIEW
    Routes::get("/Configuraciones/Programas/list","list_prog")->name("prog.list");
    //DELETE 
    Routes::delete("/Configuraciones/Programas/:id/delete","delete_prog")->name("prog.delete");
    //ADD
    Routes::post("/Configuraciones/Programas/registrar","registrar_prog")->name("prog.save");
     //EDIT PASS
     Routes::post("/Configuraciones/Programas/:id/edit","edit_prog")->name("prog.edit");
    //GET INFO
    Routes::post("/Configuraciones/Programas/:id","get_prog_by_asig")->name("prog.id");
});

/*-- Instrucciones ROUTES--*/
Routes::controller(InstruccionesController::class)->group(function () {
    //VIEW
    Routes::get("/Configuraciones/Instrucciones/list","list_inst")->name("inst.list");
    //DELETE 
    Routes::delete("/Configuraciones/Instrucciones/:id/delete","delete_inst")->name("inst.delete");
    //ADD
    Routes::post("/Configuraciones/Instrucciones/registrar","registrar_inst")->name("inst.save");
     //EDIT PASS
     Routes::post("/Configuraciones/Instrucciones/:id/edit","edit_inst")->name("inst.edit");
    //GET INFO
    Routes::post("/Configuraciones/Instrucciones/:id","get_inst_by_asig")->name("inst.id");
    });

/*-- Documentacion ROUTES--*/
Routes::controller(DocumentacionController::class)->group(function () {
    //VIEW
    Routes::get("/Configuraciones/Documentacion/list","list_doc")->name("doc.list");
    //DELETE 
    Routes::delete("/Configuraciones/Documentacion/:id/delete","delete_doc")->name("doc.delete");
    //ADD
    Routes::post("/Configuraciones/Documentacion/registrar","registrar_doc")->name("doc.save");
     //EDIT PASS
     Routes::post("/Configuraciones/Documentacion/:id/edit","edit_doc")->name("doc.edit");
    //GET INFO
    Routes::post("/Configuraciones/Documentacion/:id","get_doc_by_asig")->name("doc.id");
});

/*--  ROUTES--*/

Routes::dispatch();


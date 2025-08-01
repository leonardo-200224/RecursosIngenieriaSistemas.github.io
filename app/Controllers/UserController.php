<?php

namespace app\Controllers;

use app\Models\User;
use app\Models\Detalles_Permisos;
use app\Models\Permisos;
use Lib\Response;

class UserController extends Controller
{
    private $_user;
    private $_detalles_permiso;
    private $_permiso;
    private $result;
    private $_response;
    public function __construct()
    {
        $this->_response = Response::getInstance();
        $this->_user = new User();
        $this->_detalles_permiso = new Detalles_Permisos();
        $this->_permiso = new Permisos();
        session_start([
            'read_and_close'  => true
        ]);;
    }

    public function index()
    {
        if ($_SESSION) {

            $permisos = $_SESSION["permisos"];
            if (in_array(2, $permisos)) {
                return view("User.UserView");
            } else {
                $title = "Acceso Denegado!";
                return view("Error.Error", compact("title"));
            }
        } else {
            redirect("/");
        }
    }

    public function goto_perfil()
    {
        if ($_SESSION) {

            $id = $_SESSION["id"];
            $user = $_SESSION["usuario"];
            $permisos =  $this->get_name_permisos($_SESSION["permisos"]);

            return view("User.UserPerfil", compact("id", "user", "permisos"));
        }
    }

    public function get_user_data($user)
    {
        $this->result = $this->_user->select("id", "Usuario","nombre", "pass", "Id_Estado_fk as Estado")
            ->where("Usuario", $user)
            ->first();
        
        

        if (!empty($this->result) && !isset($this->result["error"])) {
            $this->result["permisos"] = $this->get_permisos_by_id($this->result["id"]);
        }
        
        return $this->result;
    }

    public function get_user($id)
    {
        $data = $this->_user->select("id","nombre", "Usuario", "Id_Estado_fk as Estado")
            ->where("id", $id)
            ->first();

        if (empty( $data)) {
            $this->result = $this->_response->error_409("Usuario No Existe!!");
        } else if(isset( $data["error"])){
            $this->result = $this->_response->error_500($data["error"]);
        }else{
            //$data["Estado"] = $data["Id_Estado_fk"] == 1;

            $this->result = $this->_response->error_200();
            $this->result["data"] = $data;
        }

        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function get_user_permisos($id)
    {
        $permisos = $this->get_permisos_by_id($id);

        $data = $this->_permiso->select("nombre", "tipo")
            ->get();

        http_response_code(200);


        echo '<div class="row">';
        foreach ($data as $per) {

            $name = $per["nombre"];
            $tipo = $per["tipo"];
            $estado = in_array($tipo, $permisos) ? "checked" : "";
            echo (
                "<div class='d-inline mb-3 text-center col-md-4'>" .
                "    <p><b>$name</b></p>" .
                "    <div class='toggle-flip'>" .
                "        <label>" .
                "            <input name= '$tipo' type='checkbox' $estado><span class='flip-indecator' data-toggle-on='ON' data-toggle-off='OFF'></span>" .
                "        </label>" .
                "    </div>" .
                "</div>"
            );
        }
        echo '</div>';
        die();
    }

    public function list_users()
    {
        $data = $this->_user->select("id","nombre", "Usuario", "Id_Estado_fk as Estado")
            ->get();

        if (empty($data)) {
            $this->result = $this->_response->error_409();
        } else {
            $this->result = $this->_response->error_200();

            foreach ($data as &$user) {

                if ($user['Estado'] == 2) {
                    if ($user['id'] != 1) {
                        $user['Estado'] = '<span class="badge text-bg-success">Activo</span>';
                        $user['acciones'] = '<div class="btn-group" role="group" aria-label="btn Group">
                        <button class="btn-sm btn btn-primary" onclick="btnPassFormn_onclick(' . $user['id'] . ')" ><i class="fa fa-key"></i></button>

                        <button class="btn-sm btn btn-warning" onclick="btnEditarUser_onclick(' . $user['id'] . ');" ><i class="fa fa-pencil"></i></button>
                        
                        <button class="btn btn-danger btn-sm" type="button" onclick="btnEliminarUser_onclick(' . $user['id'] . ');"><i class="fa fa-trash"></i></button>
                    
                        <div/>';
                    } else {
                        $user['Estado'] = '<span class="badge text-bg-success">Activo</span>';
                        $user['acciones'] = '<div class"text-center">
                        <h5 class="badge text-bg-info">Super Administrador</h5>
                        </div>';
                    }
                } else if ($user['Estado'] == 3){
                    $user['Estado'] = '<span class="badge text-bg-danger">Inactivo</span>';
                    $user['acciones'] = '<div class="btn-group" role="group" aria-label="btn Group">
                    <button class="btn btn-success btn-sm" type="button" onclick="btnReingresarUser_onclick(' . $user['id'] . ');"><i class="fa fa-reply-all"></i></button>
                    <button class="btn btn-danger btn-sm" type="button" onclick="btnEliminarUser_onclick(' . $user['id'] . ');"><i class="fa fa-trash"></i></button>
                    <div/>';
                } else{
                    $user['Estado'] = '<span class="badge text-bg-warning">Pendiente</span>';
                    $user['acciones'] = '<div class="btn-group" role="group" aria-label="btn Group">
                    <button class="btn btn-success btn-sm" type="button" onclick="btnReingresarUser_onclick(' . $user['id'] . ');"><i class="fa fa-reply-all"></i></button>
                    
                    <div/>';
                }
            }

            $this->result["data"] = $data;
        }

        http_response_code(200);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function list_permisos()
    {
        $data = $this->_permiso->select("nombre", "tipo")
            ->get();
        http_response_code(200);


        echo '<div class="row">';
        foreach ($data as $per) {
            $name = $per["nombre"];
            $tipo = $per["tipo"];
            echo (
                "<div class='d-inline mb-3 text-center col-md-4'>" .
                "    <p><b>$name</b></p>" .
                "    <div class='toggle-flip'>" .
                "        <label>" .
                "            <input name= '$tipo' type='checkbox'><span class='flip-indecator' data-toggle-on='ON' data-toggle-off='OFF'></span>" .
                "        </label>" .
                "    </div>" .
                "</div>"
            );
        }
        echo '</div>';
        die();
    }

    public function registrar_user()
    {
        $json = $_POST;

        if (isset($json["user_name"]) && isset($json["pass"]) && isset($json["user"])) {
            if (isset($json["estado"])){
                $estado = $json["estado"]=="on" ? 2 : 1;
            }else{
                $estado = 3;
            }

            $this->result = $this->_user->insert(array(
                "Usuario" => $json["user"],
                "pass" => md5($json["pass"]),
                "nombre" => $json["user_name"],
                "Id_Estado_fk" => $estado
            ));
            
            $data = $this->result;

            if (isset($this->result["id"])) {
                $this->result = $this->_response->error_200("Registro Guardado Correctamente");
                $this->result["icon"] = "success";
            } else {
                $this->result = $this->_response->error_500("nombre de usuario ya existe");
                $this->result["icon"] = "info";
            }

            $this->result["data"] = $data;
        } else {
            $this->result = $this->_response->error_400();
            
            $this->result["icon"] = "warning";
        }
        $this->result["datas"] = $json;
        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }
    
    public function edit_user($id)
    {
        $json = $_POST;
        $permisos = $_SESSION["permisos"];
        if (in_array(2, $permisos)) {

            if (isset($json["user"]) && isset($json["user_name"]) ) {
                $data  = $this->_user->update_by_id($id, array(
                    "Usuario" => $json["user"],"nombre" => $json["user_name"],
                    "Id_Estado_fk"  => isset($json["estado"]) ? 2 : 3
                ));

                if (!isset( $data["error"])) {
                    $this->result = $this->_response->error_200("Registro Actualizado");
                    $this->result["icon"] = "success";
                } else {

                    $this->result = $this->_response->error_500("Registro No Actualizado");
                    $this->result["icon"] = "warning";
                    $this->result["data"] =  $data["error"];

                }
            } else {
                $this->result = $this->_response->error_400();
                $this->result["icon"] = "warning";
            }
        } else {
            $this->result = $this->_response->error_500("Acceso Denegado!!");
            $this->result["icon"] = "warning";
        }
        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function edit_user_password($id)
    {
        $json = $_POST;
        $permisos = $_SESSION["permisos"];
        if (in_array(3, $permisos)) {
            if (isset($json["pass"])) {
                $data  = $this->_user->update_by_id($id, array(
                    "pass" => md5($json["pass"])
                ));

                if (!isset( $data["error"])) {
                    $this->result = $this->_response->error_200("Registro Actualizado");
                    $this->result["icon"] = "success";
                } else {
                    $this->result = $this->_response->error_500("Registro No Actualizado");
                    $this->result["icon"] = "warning";
                    $this->result["data"] =  $data["error"];

                }
            } else {
                $this->result = $this->_response->error_400();
                $this->result["icon"] = "warning";
            }
        } else {
            $this->result = $this->_response->error_500("Acceso Denegado!!");
        }

        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function registrar_permiso($id)
    {
        $json = $_POST;
        $this->_detalles_permiso->delete()
            ->where("id_usuario", $id)
            ->get();

        $this->result = $this->_response->error_200();
        $data = &$this->result["data"];
        $data["ID"] = $id;
        if ($json) {
            foreach ($json as $per => $value) {
                $row = $this->_detalles_permiso->insert(array(
                    "id_usuario" => $id,
                    "id_permiso" => $per
                ));

                $data[] = array($per => $row);
            }
        }
        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function reingresar_user($id)
    {
        $permisos = $_SESSION["permisos"];
        if (in_array(2, $permisos)) {

            $data = $this->_user->update_by_id(
                $id,
                array(
                    "Id_Estado_fk" => 2
                )
            );
            if (!isset( $data["error"])) {
                $this->result = $this->_response->error_200("Registro Actualizado");
                $this->result["icon"] = "success";
            } else {
                $this->result = $this->_response->error_500("Registro No Actualizado");
                $this->result["icon"] = "warning";
                $this->result["data"] =  $data["error"];

            }
        } else {
            $this->result = $this->_response->error_500("Acceso Denegado!!");
            $this->result["icon"] = "warning";
        }
        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function delete_user($id)
    {
        $permisos = $_SESSION["permisos"];
        if (in_array(2, $permisos)) {

            $this->result = $this->_user->delete_by_id($id);
            if ($this->result) {
                $this->result = $this->_response->error_200("Registro Eliminado");
                $this->result["icon"] = "success";
            } else {
                $this->result = $this->_response->error_500("Registro No Eliminado");
                $this->result["icon"] = "warning";
            }
        } else {
            $this->result = $this->_response->error_500("Acceso Denegado!!");
            $this->result["icon"] = "warning";
        }

        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    private function get_permisos_by_id($id)
    {
        $data = $this->_detalles_permiso->select("id_permiso")
            ->where("id_usuario", $id)
            ->get();

        $permisos = array();

        foreach ($data as $val) {
            $permisos[] = $val['id_permiso'];
        }

        return $permisos;
    }

    private function get_name_permisos($id)
    {
        $this->result = $this->_permiso->select("nombre")
            ->where("tipo", $id)
            ->get();

        $permisos = array();

        foreach ($this->result as $val) {
            $permisos[] = $val['nombre'];
        }

        return $permisos;
    }
}

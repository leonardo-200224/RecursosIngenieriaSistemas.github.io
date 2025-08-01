<?php

namespace app\Controllers;
use app\Models\Programas;
use Lib\Response;

class ProgramasController extends Controller
{
    private $_prog;
    private $result;
    private $_response;

    public function __construct()
    {
        session_start([
            'read_and_close'  => true
        ]);;
        $this->_response = Response::getInstance();
        $this->_prog = new Programas();
    }
    
    public function get_prog_by_asig($id, $print=True){
        $data = $this->_prog->select("id","NOMBRE","ENLACE")
        ->where("id_asig", $id)
        ->get();
  
        if (empty( $data)) {
            $this->result = $this->_response->error_409("Sin registros!!");
        } else if(isset( $data["error"])){
            $this->result = $this->_response->error_500($data["error"]);
        }else{

            $this->result = $this->_response->error_200();
            $this->result["data"] = $data;
        }

        if($print){
            http_response_code($this->result["code"]);
            echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
            die();
        }else{
            return $this->result;
        }
    }

    public function delete_prog($id)
    {
        $permisos = $_SESSION["permisos"];
        if (in_array(6, $permisos)) {
        
            $this->result = $this->_prog->delete_by_id($id);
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

    public function registrar_prog()
    {
        $json = $_POST;
        
        $permisos = $_SESSION["permisos"];
        if (in_array(4, $permisos)) {
            
            if (isset($json["nombre"]) && isset($json["enlace"]) && isset($json["id_asig"]) ) {
                $data = $this->_prog->insert(array(
                    "NOMBRE" => $json["nombre"],
                    "ENLACE" => $json["enlace"],
                    "id_asig" => $json["id_asig"]

                ));
                
                if (isset($data["id"])) {
                    $this->result = $this->_response->error_200("Registro Guardado Correctamente");

                    $this->result["id"] =$data["id"];
                    $this->result["icon"] = "success";
                } else {
                    $this->result = $this->_response->error_500("Programa ya existe");
                    $this->result["error"] = $data;
                    $this->result["icon"] = "info";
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

    public function edit_prog($id)
    {
        $json = $_POST;
        $permisos = $_SESSION["permisos"];
        if (in_array(5, $permisos)) {

            if (isset($json["nombre"]) && isset($json["enlace"])) {

                $data = $this->_prog->update_by_id($id, array(
                    "nombre" => $json["nombre"],
                    "enlace"  => $json["enlace"] 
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

}
<?php

namespace app\Controllers;
use app\Models\Asignaturas;
use Lib\Response;

class AsignaturasController extends Controller
{
    private $_asig;
    private $result;
    private $_response;

    public function __construct()
    {
        session_start([
            'read_and_close'  => true
        ]);
        $this->_response = Response::getInstance();
        $this->_asig = new Asignaturas();
    }

    public function list(){
        $data = $this->_asig->select("ASIGNATURAS.id AS id","NOMBRE_ASIG","IMGBG.ENLACE as enlace")
        ->where("Id_Estado_fk","2")
        ->join("INNER","IMGBG","img_fk","ID")
        ->get();
     
        if (empty( $data)) {
            $this->result = $this->_response->error_409("Registro No Existes!!");
        } else if(isset( $data["error"])){
            $this->result = $this->_response->error_500($data["error"]);
        }else{
            
            $this->result = $this->_response->error_200();
            $this->result["data"] = $data;
        }

        
        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }


    public function list_asig(){
        $data = $this->_asig->select("id","NOMBRE_ASIG","Id_Estado_fk as Estado")
            
            ->get();
      
        if (isset($data["error"])) {
            $this->result = $this->_response->error_409();

        } else {
            $this->result = $this->_response->error_200();
            foreach ($data as &$asig) {
                $asig['acciones'] = '<div class="btn-group" role="group" aria-label="btn Group">
                        
                        <button class="btn-sm btn btn-warning" onclick="btnEditarAsig_onclick(' . $asig['id'] . ');" ><i class="fa fa-pencil"></i></button>
                        
                        <button class="btn btn-danger btn-sm" type="button" onclick="btnEliminarAsig_onclick(' . $asig['id'] . ');"><i class="fa fa-trash"></i></button>
                    
                        <div/>';

                if ($asig['Estado'] == 2) {
                    $asig['Estado'] = '<span class="badge text-bg-success">Activo</span>';
                } else if ($asig['Estado'] == 3){
                    $asig['Estado'] = '<span class="badge text-bg-danger">Inactivo</span>';
                    
                } else{
                    $asig['Estado'] = '<span class="badge text-bg-warning">Pendiente</span>';
                    
                }
            }

            $this->result["data"] = $data;
        }

        http_response_code(200);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function get_asig_by_id($id, $print=True){
        $data = $this->_asig->select("ASIGNATURAS.id AS id","NOMBRE_ASIG","Id_Estado_fk as Estado","IMGBG.ENLACE as enlace")
        ->join("INNER","IMGBG","img_fk","ID")
        ->where("ASIGNATURAS.id", $id)
        ->first();
  
        if (empty( $data)) {
            $this->result = $this->_response->error_409("Registro No Existe!!");
        } else if(isset( $data["error"])){
            $this->result = $this->_response->error_500($data["error"]);
        }else{
            //$data["Estado"] = $data["Id_Estado_fk"] == 1;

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

    public function delete_asig($id)
    {
        $permisos = $_SESSION["permisos"];
        if (in_array(6, $permisos)) {

            $this->result = $this->_asig->delete_by_id($id);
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

    public function registrar_asig()
    {
        $json = $_POST;

        if (isset($json["NOMBRE_ASIG"]) && isset($json["img_fk"]) ) {
            $data = $this->_asig->insert(array(
                "NOMBRE_ASIG" => $json["NOMBRE_ASIG"],
                "img_fk" => $json["img_fk"],
                "Id_Estado_fk"=>isset($json["estado"])?2:3
            ));
            
            if (isset($data["id"])) {
                $this->result = $this->_response->error_200("Registro Guardado Correctamente");

                $this->result["id"] =$data["id"];
                $this->result["icon"] = "success";
            } else {

                $this->result = $this->_response->error_500("Asignatura ya existe");

                $this->result["error"] = $data;
                $this->result["icon"] = "info";
            }
            
        } else {
            $this->result = $this->_response->error_400();
            
            $this->result["icon"] = "warning";
        }
        
        
        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    public function edit_asig($id)
    {
        $json = $_POST;
        $permisos = $_SESSION["permisos"];
        if (in_array(5, $permisos)) {

            if (isset($json["NOMBRE_ASIG"]) && isset($json["img_fk"]) &&  isset($json["img_fk"])) {
                $data = $this->_asig->update_by_id($id, array(
                    "NOMBRE_ASIG" => $json["NOMBRE_ASIG"],
                    "img_fk" => $json["img_fk"],
                    "Id_Estado_fk"=>isset($json["estado"])?2:3
                ));

                if (!isset( $data["error"])) {
                    $this->result = $this->_response->error_200("Registro Actualizado");
                    $this->result["icon"] = "success";
                } else {
                    $this->result = $this->_response->error_500("Registro No Actualizado");
                    $this->result["data"] =  $data["error"];
                    $this->result["icon"] = "warning";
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
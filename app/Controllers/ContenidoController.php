<?php

namespace app\Controllers;

use Lib\Response;
use app\Controllers\AsignaturasController;
use app\Controllers\InstruccionesController;
use app\Controllers\DocumentacionController;
use app\Controllers\ProgramasController;
use Exception;

class ContenidoController extends Controller
{
    private $result;
    private $_response;
    private $_asig;
    private $_doc;
    private $_inst;
    private $_prog;

    public function __construct()
    {

        session_start([
            'read_and_close'  => true
        ]);;

        $this->_response = Response::getInstance();
        $this->_asig = new AsignaturasController();

        $this->_doc = new DocumentacionController();
        $this->_inst = new InstruccionesController();
        $this->_prog = new ProgramasController();
    }

    public function index()
    {
        if ($_SESSION) {

            $permisos = $_SESSION["permisos"];
            if (in_array(2, $permisos)) {
                return view("ContenidoView.ContenidoView");
            } else {
                $title = "Acceso Denegado!";
                return view("Error.Error", compact("title"));
            }
        } else {
            redirect("/");
        }
    }

    public function getAllDataAsig($id)
    {
        $this->result = $this->_asig->get_asig_by_id($id, False);

        if ($this->result["status"] != "error") {
            $inst = $this->_inst->get_inst_by_asig($id, False);
            $doc = $this->_doc->get_doc_by_asig($id, False);
            $prog = $this->_prog->get_prog_by_asig($id, False);

            $this->result["data"]["inst"] = $inst["status"] != "error" ? $inst["data"] : [];
            $this->result["data"]["doc"] = $doc["status"] != "error" ? $doc["data"] : [];
            $this->result["data"]["prog"] = $prog["status"] != "error" ? $prog["data"] : [];
        }

        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }
}

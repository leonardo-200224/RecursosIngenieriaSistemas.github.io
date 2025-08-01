<?php

namespace app\Controllers;
use app\Controllers\AsignaturasController;
use app\Controllers\InstruccionesController;
use app\Controllers\DocumentacionController;
use app\Controllers\ProgramasController;

class HomeController extends Controller
{
    private $_asig;
    private $_doc;
    private $_inst;
    private $_prog;

    public function __construct()
    {
        session_start([
            'read_and_close'  => true
        ]);
        $this->_asig = new AsignaturasController();
        $this->_doc = new DocumentacionController();
        $this->_inst = new InstruccionesController();
        $this->_prog = new ProgramasController();
        
    }
    public function index()
    {
        if (!isset($_SESSION["activo"])) {
            redirect("/");
        }else{
            return view("Home.HomeView");   
        }
        
    }

    public function view_asig($id){
        $data = $this->_asig->get_asig_by_id($id, False);

        if ($data["status"] != "error") {
            $data = $data["data"];
            $inst = $this->_inst->get_inst_by_asig($id, False);
            $doc = $this->_doc->get_doc_by_asig($id, False);
            $prog = $this->_prog->get_prog_by_asig($id, False);

            $data["inst"] = $inst["status"] != "error" ? $inst["data"] : [];
            $data["doc"] = $doc["status"] != "error" ? $doc["data"] : [];
            $data["prog"] = $prog["status"] != "error" ? $prog["data"] : [];
        }
        
        return view("AsignaturasView.AsignaturasInfoView",compact("data"));
    }

}

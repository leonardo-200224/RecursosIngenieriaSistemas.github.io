<?php

namespace app\Controllers;

use app\Models\TIPO_ID;
use Lib\Response;

class ConfigController extends Controller
{

    private $items;
    public function __construct()
    {
        $this->items = array();
        session_start([
            'read_and_close'  => true
        ]);;
    }

    public function index()
    {
        if ($_SESSION) {
            $permisos = $_SESSION["permisos"];
            if (in_array(1, $permisos)) {
                
                return view("Config.ConfigView");
            } else {
                $title = "Acceso Denegado!";
                $content= "Su usuario no cuenta con los permisos";
                return view("Error.ExceptionView", compact("title","content"));
            }
        } else {
            redirect("/");
        }
    }
    
    
    
}

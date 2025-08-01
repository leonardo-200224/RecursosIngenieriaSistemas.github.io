<?php

namespace app\Controllers;
use app\Models\Imgbg;
use Lib\Response;

class ImgbgController extends Controller
{
    private $_img;
    private $result;
    private $_response;

    public function __construct()
    {
        session_start([
            'read_and_close'  => true
        ]);;
        $this->_response = Response::getInstance();
        $this->_img = new Imgbg();
    }

    
    public function list_img(){
        $data = $this->_img->select("id","ENLACE")
            ->get();
      
        if (isset($data["error"])) {
            $this->result = $this->_response->error_409();
        } else {
            $this->result = $this->_response->error_200();
            
            $this->result["data"] = $data;
        }

        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);
        die();
    }

    
}
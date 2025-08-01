<?php
namespace Lib;
class Response{
    private $response;
    private static $instance=null;
    private function __construct(){
        $response =array(
            "status"=> "ok",
            "code"=>0,
            "msg"=>"",
            "data"=>array()
        );
    }

    public static function getInstance(){
        if(self::$instance==null){
            self::$instance=new Response();
        }

        return self::$instance;
    }
    public function error_404(){
        
        $this->response["status"]="error";
        $this->response["code"]=404;
        $this->response["msg"]="Not Found";
        $this->response["data"]=array();
        return $this->response;
    }

    public function error_200($msg = "ok"){
        
        $this->response["status"]="ok";
        
        $this->response["code"]=200;
        $this->response["msg"]=$msg;
        $this->response["data"]=array();
        return $this->response;
    }

    public function error_409($msg = "NO CONTENT"){
        

        $this->response["status"]="error";
        $this->response["code"]=409;
        $this->response["msg"]=$msg;
        $this->response["data"]=array();
        return $this->response;
    }

    public function error_405(){
        
        $this->response["status"]="error";
        $this->response["code"]=405;
        $this->response["msg"]="Metodo no permitido!";
        $this->response["data"]=array();
        return $this->response;
    }

    public function error_400(){
        
        $this->response["status"]="error";
        $this->response["code"]=400;
        $this->response["msg"]="Datos Enviados Incorrectamente!";
        $this->response["data"]=array();
        return $this->response;
    }

    public function error_500($msg = "INTERNAL SERVER ERROR!"){
        
        $this->response["status"]="error";
        $this->response["code"]=500;
        $this->response["msg"]=$msg;
        $this->response["data"]=array();
        return $this->response;
    }
}
?>
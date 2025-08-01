<?php

namespace app\Controllers;

use Lib\Response;
use app\Models\User_Token;
use app\Models\Detalles_Permisos;
use app\Controllers\UserController;

class LoginController extends Controller
{
    private $_response;
    private $_user;
    private $_token;
    private $_permiso;
    private $result;
    public function __construct()
    {
        $this->_response = Response::getInstance();
        $this->_user = new UserController();
        $this->_token = new User_Token();
        $this->_permiso = new Detalles_Permisos();
        session_start();
    }

    public function index()
    {
        if (isset($_SESSION['activo'])) {
            redirect(route("home.index"));
        }

        return view("Login.LoginView");
    }

    public function auth()
    {
        $json = $_POST; //json_decode(file_get_contents("php://input",true));

        if (isset($json["user_login"]) && isset($json["pass_login"])) {

            $data = $this->_user->get_user_data($json["user_login"]);

            if (!isset($data["error"])) {

                if (!empty($data)) {

                    if (md5($json['pass_login']) == $data['pass']) {
                        if ($data['Estado'] != 2) {
                            $this->result = $this->_response->error_409("El usuario esta inactivo!!");
                        } else {
                            $this->result = $this->_response->error_200();
                            $this->result["data"] = $data;

                            $_SESSION['id'] = $data['id'];
                            $_SESSION['nombre'] = $data['nombre'];
                            $_SESSION['usuario'] = $data['Usuario'];
                            $_SESSION['activo'] = true;
                            $_SESSION['permisos'] = $data['permisos'];
                        }
                    } else {
                        $this->result = $this->_response->error_409("La contraseña es incorrecta!!");
                    }
                } else {
                    $this->result = $this->_response->error_409("Usuario Incorrecto!!");
                }
            } else {
                $this->result = $this->_response->error_500($data["error"]);
            }
        } else {
            $this->result = $this->_response->error_400();
        }

        http_response_code($this->result["code"]);
        echo json_encode($this->result, JSON_UNESCAPED_UNICODE);

        die();
    }

    public function exit_session()
    {
        session_destroy();
        redirect("/");
    }
}

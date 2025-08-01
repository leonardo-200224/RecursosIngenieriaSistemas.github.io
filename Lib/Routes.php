<?php

namespace Lib;

class Routes
{
    private static $routes = [];
    private static $class_controller = null;
    private static $method;
    private static $uri;
    private static $callback;
    public static function get($uri, $callback)
    {
        self::$uri = trim($uri, "/");
        self::$method = "GET";
        self::$callback = $callback;

        self::add_route();

        return new self();
    }

    public static function post($uri, $callback)
    {
        self::$uri = trim($uri, "/");
        self::$method = "POST";
        self::$callback = $callback;

        self::add_route();

        return new self();
    }

    public static function delete($uri, $callback)
    {
        self::$uri = trim($uri, "/");
        self::$method = "DELETE";
        self::$callback = $callback;

        self::add_route();

        return new self();
    }

    public static function put($uri, $callback)
    {
        self::$uri = trim($uri, "/");
        self::$method = "PUT";
        self::$callback = $callback;

        self::add_route();

        return new self();
    }

    public static function controller($controller)
    {
        self::$class_controller = $controller;
        return new self();
    }
    public static function group($callback)
    {
        $callback();
    }

    public static function name($name)
    {
        self::$routes[self::$method][self::$uri]['name'] = $name;
    }

    public static function route($name)
    {
        $routes = array_merge(self::$routes["POST"], self::$routes["GET"]);
        
        foreach ($routes as $route => $callback) {
            $route_name = $callback['name'];

            if ($name == $route_name) {
                return $route;
            }
        }

        return 0;
    }

    private static function add_route()
    {
        
        if (!(is_callable(self::$callback))) {
            if (!(is_array(self::$callback))) {
                self::$callback = array(self::$class_controller, self::$callback);
            }
        }

        self::$routes[self::$method][self::$uri] = array(
            "name" => self::$uri,
            "callback" => self::$callback
        );
    }
    public static function dispatch()
    {
        $method = $_SERVER["REQUEST_METHOD"];

        $uri = get_uri();

        foreach (self::$routes[$method] as $route => $callback) {
            $callback = $callback['callback'];

            if (strpos($route, ":") != False) {
                $route = preg_replace("#:[a-zA-z0-9]+#", "([a-zA-z0-9]+)", $route);
            }


            if (preg_match("#^$route$#", $uri, $matches)) {
                
                $matches = array_slice($matches, 1);

                if (is_array($callback)) {

                    $controller = new $callback[0];
                    $response = $controller->{$callback[1]}(...$matches);
                } else if (is_callable($callback)) {
                    $response = $callback(...$matches);
                }

                if (is_array($response) || is_object($response)) {
                    header("Content-Type: application/json");
                    echo (json_encode($response));
                } else {
                    echo ($response);
                }

                
                return;
            }
        }
        
        $title = "Error 404!!";
        $content = "Ruta $uri not Found!!";
        echo view("Error.ExceptionView", compact("title", "content"));
        die();
    }
}

<?php

use Lib\Routes;

$bool = 0;

function get_uri($full_uri = false)
{
    $uri = trim($_SERVER["REQUEST_URI"], "/");
    $pos = strpos($uri, "?");

    if ($pos !== false & $full_uri !== true) {
        $uri = substr($uri, 0, $pos);
    }

    return $uri;
}

function replace_uri_var($key, $value)
{
    $uri = get_uri(true);

    if (strpos($uri, "?") !== False) {
        if (strpos($uri, $key) != False) {
            $uri = preg_replace("#$key=[0-9]#", "{$key}={$value}", get_uri(true));
        } else {
            $uri = "{$uri}&{$key}={$value}";
        }
    } else {
        $uri = "{$uri}?{$key}={$value}";
    }

    return $uri;
}

function route($name, $value = null)
{
    $route =  Routes::route($name);

    if (strpos($route, ":") != False) {
        if ($value == null) {
            return null;
        }

        $route = preg_replace("#:[a-zA-z0-9]+#", "$value", $route);
    }

    return BASE_URL . $route;
}

function resource($resource, $public = true)
{
    if ($public) {
        return BASE_URL . "{$resource}";
    } else {
        return BASE_URL . "{$resource}";
    }

    //return 
}

function get_component($component, $param = [])
{
    $component = str_replace(".", "/", $component);

    $component = "../resources/assets/{$component}.php";

    if (file_exists($component)) {
        extract($param);
        ob_start();
        include $component;

        $component = ob_get_clean();
    } else {
        $title = "Error!!";
        $content = "component $component doesnt exist!!'";

        die(view("Error.ExceptionView", compact("title", "content")));
    }

    return $component;
}

function view($view, $param = [])
{

    extract($param);
    $ruta = str_replace(".", "/", $view);

    $ruta = "../resources/Views/{$ruta}.php";

    if (file_exists($ruta)) {
        ob_start();
        include $ruta;

        $ruta = ob_get_clean();

        return $ruta;
    } else {
        $title = "Error!!";
        $content = "View $view doesnt exist!!!";
        die(view("Error.ExceptionView", compact("title", "content")));
    }
}

function is_currentt_route($name)
{

    $uri = BASE_URL . get_uri();
    $name = "#^" . route($name) . "#";

    return (preg_match($name, $uri));
}


function redirect($uri)
{
    header("Location: {$uri}");
}

function startSection()
{
    ob_start();
}
/*
function endSection()
{
    return ob_get_clean();
}*/

function endSection($view, $slot, $param = array())
{
    $component = ob_get_clean();
    $param[$slot] = $component;


    $view = get_component($view,$param);


    return $view;
}

function endSection2()
{
    return ob_get_clean();
}

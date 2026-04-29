<?php

class Router {

    public static function route() {

        $url = $_GET['url'] ?? 'home';
        $url = explode('/', trim($url, '/'));

        $controllerName = ucfirst($url[0]) . 'Controller';
        $method = $url[1] ?? 'index';

        if (!class_exists($controllerName)) {
            die("❌ Controlador no existe");
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            die("❌ Método no existe");
        }

        $controller->$method();
    }
}
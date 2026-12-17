<?php

class Route {
    public function start() {
        $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $url = str_replace('/pr8', '', $url);
        $route = explode('/', $url);

        if ($route[2]) {
            $controller_name = $route[2];
        } else {
            $controller_name = CONTROLLERDEFAULT;
        }

        if ($route[3]) {
            $action = $route[3];
        } else {
            $action = ACTIONDEFAULT;
        }

        $controller_path = 'controllers/' . strtolower($controller_name) . '.php';
        $model_path = 'models/' . strtolower($controller_name) . '.php';

        if (file_exists($model_path)) {
            include_once $model_path;
        }

        if (file_exists($controller_path)) {
            include_once $controller_path;
            $controller_name .= 'Controller';
            $controller = new $controller_name;

        if (method_exists($controller, $action)) {
            $controller->$action();
        }
    }
}
}
?>
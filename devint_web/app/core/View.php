<?php

class View {

    public static function render($view, $data = []) {

        extract($data);

        $viewPath = ROOT . "/app/views/$view.php";

        if (!file_exists($viewPath)) {
            die("❌ Vista no encontrada");
        }

        require ROOT . "/app/views/layouts/main.php";
    }
}
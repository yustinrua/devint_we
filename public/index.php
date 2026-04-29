<?php

define('ROOT', dirname(__DIR__));

// AUTOCARGA
spl_autoload_register(function ($class) {

    $paths = [
        ROOT . "/app/core/$class.php",
        ROOT . "/app/controllers/$class.php",
        ROOT . "/app/models/$class.php"
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});



// =========================
// APP GENERAL
// =========================
$app = new App();
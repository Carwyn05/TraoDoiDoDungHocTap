<?php
session_start();

require_once '../app/config/config.php';
require_once '../app/core/helpers.php';
require_once '../app/core/Database.php';
require_once '../app/core/Logger.php';
require_once '../app/core/Controller.php';
require_once '../app/core/Model.php';
require_once '../app/core/App.php';
require_once '../app/core/Upload.php';

spl_autoload_register(function (string $class): void {
    $file = dirname(__DIR__) . '/app/models/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

$app = new App();
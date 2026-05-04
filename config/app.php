<?php

define('APP_NAME', 'PulseOps IncidentHub');
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/');

$sessionPath = BASE_PATH . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'sessions';
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0775, true);
}
session_save_path($sessionPath);
session_start();

spl_autoload_register(function ($class) {
    foreach (['core', 'controllers', 'models', 'helpers'] as $folder) {
        $file = BASE_PATH . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

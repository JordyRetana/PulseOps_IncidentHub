<?php

require_once __DIR__ . '/../config/app.php';

$router = require BASE_PATH . '/routes/web.php';
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);


<?php

$router = new Router();

$router->get('/', [AuthController::class, 'login']);
$router->get('/login', [AuthController::class, 'login']);
$router->post('/login', [AuthController::class, 'authenticate']);
$router->get('/register', [AuthController::class, 'register']);
$router->post('/register', [AuthController::class, 'store']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);
$router->get('/incidents', [PageController::class, 'show']);
$router->get('/services', [PageController::class, 'show']);
$router->get('/alerts', [PageController::class, 'show']);
$router->get('/on-call', [PageController::class, 'show']);
$router->get('/reports', [PageController::class, 'show']);
$router->get('/postmortems', [PageController::class, 'show']);
$router->get('/runbooks', [PageController::class, 'show']);
$router->get('/integrations', [PageController::class, 'show']);
$router->get('/settings', [PageController::class, 'show']);
$router->post('/incidents', [IncidentController::class, 'store']);

return $router;

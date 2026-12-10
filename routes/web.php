<?php

use App\Controllers\AuthController;

// Crear controlador de autenticación
$authController = new AuthController($db);
$dashboardController = new \App\Controllers\DashboardController($db);
$serviciosController = new \App\Controllers\ServiciosController($db);

// Mostrar dashboard protegido
$router->get(
    '/dashboard',
    [$dashboardController, 'index']
);

// Mostrar servicios (ruta protegida)
$router->get(
    '/servicios',
    function () use ($serviciosController) {
        \App\Middleware\AuthMiddleware::verificar();
        $serviciosController->vista();
    }
);

// Mostrar formulario de login
$router->get(
    '/login',
    [$authController, 'login']
);

// Procesar credenciales
$router->post(
    '/login',
    [$authController, 'authenticate']
);

// Cerrar sesión
$router->post(
    '/logout',
    [$authController, 'logout']
);

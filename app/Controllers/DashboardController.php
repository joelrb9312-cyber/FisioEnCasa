<?php

namespace App\Controllers;

use PDO;
use App\Middleware\AuthMiddleware;

class DashboardController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function index(): void
    {
        // Verificar que el usuario haya iniciado sesión
        AuthMiddleware::verificar();

        // Obtener información del usuario autenticado
        $usuario = $_SESSION['usuario'];

        // Mostrar el dashboard
        require_once __DIR__ . '/../Views/dashboard/index.php';
    }
}

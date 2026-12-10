<?php

namespace App\Middleware;

class AuthMiddleware
{
    public static function verificar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['usuario'])) {
            header('Location: /FisioEnCasa/public/login');
            exit;
        }
    }
}

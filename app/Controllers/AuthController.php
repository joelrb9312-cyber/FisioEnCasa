<?php

namespace App\Controllers;

use PDO;
use Core\Response;

class AuthController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mostrar formulario de inicio de sesión
    public function login(): void
    {
        require_once __DIR__ . '/../Views/auth/login.php';
    }

    // Validar credenciales
    public function authenticate(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $correo = trim($_POST['correo'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($correo === '' || $password === '') {
            http_response_code(400);
            echo "Completa todos los campos.";
            return;
        }

        $sql = "SELECT id_usuario, nombre, correo, password
                FROM usuarios
                WHERE correo = :correo
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':correo' => $correo]);

        $usuario = $stmt->fetch();

        if (!$usuario || !password_verify($password, $usuario['password'])) {
            http_response_code(401);
            echo "Correo o contraseña incorrectos.";
            return;
        }

        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id' => $usuario['id_usuario'],
            'nombre' => $usuario['nombre'],
            'correo' => $usuario['correo']
        ];

        header('Location: /FisioEnCasa/public/dashboard');
        exit;
    }

    // Cerrar sesión
    public function logout(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        header('Location: /FisioEnCasa/public/login');
        exit;
    }
}

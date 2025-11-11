<?php
session_start();

$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'control_placas';

try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// ✅ evitar duplicación de funciones
if (!function_exists('require_login')) {
    function require_login() {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php');
            exit;
        }
    }
}

if (!function_exists('require_role')) {
    function require_role($role) {
        require_login();
        if ($_SESSION['user']['role'] !== $role) {
            if ($_SESSION['user']['role'] === 'admin') header('Location: admin_dashboard.php');
            else header('Location: operator_dashboard.php');
            exit;
        }
    }
}

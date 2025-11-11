<?php
// init_admin.php - ejecutar una vez para crear usuario admin inicial
require 'config.php';

$admin_user = 'admin';
$admin_pass = 'Admin123!'; // cámbialo al ejecutar por seguridad
$full_name = 'Administrador';

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$admin_user]);
if ($stmt->fetch()) {
    echo "Usuario admin ya existe. Borra init_admin.php por seguridad.";
    exit;
}

$hash = password_hash($admin_pass, PASSWORD_DEFAULT);
$insert = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'admin')");
$insert->execute([$admin_user, $hash, $full_name]);

echo "Usuario admin creado: {$admin_user} / {$admin_pass}. BORRA ESTE ARCHIVO init_admin.php por seguridad.";

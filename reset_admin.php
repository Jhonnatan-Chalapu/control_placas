<?php
// reset_admin.php - Ejecutar UNA vez para forzar password nuevo para 'admin'. BORRAR luego.
require 'config.php';

$username = 'admin';
$newpass = 'Admin123!'; // cambia aquí si quieres otra contraseña segura

$hash = password_hash($newpass, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    $upd = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $upd->execute([$hash, $username]);
    echo "Contraseña del usuario '$username' actualizada a: $newpass\nBORRA reset_admin.php después de usarlo.";
} else {
    // si no existe, lo insertamos
    $ins = $pdo->prepare("INSERT INTO users (username, password, full_name, role) VALUES (?, ?, ?, 'admin')");
    $ins->execute([$username, $hash, 'Administrador']);
    echo "Usuario admin creado con contraseña: $newpass\nBORRA reset_admin.php después de usarlo.";
}

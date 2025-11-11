<?php
// debug_login.php - úsalo sólo para diagnóstico. BORRAR cuando termines.
require 'config.php';
header('Content-Type: text/plain');

// recibe parámetros en la URL: ?user=admin&pass=Admin123!
$user = $_GET['user'] ?? 'admin';
$pass = $_GET['pass'] ?? 'Admin123!';

echo "Comprobando usuario: $user\n\n";

// Buscar en BD
$stmt = $pdo->prepare("SELECT id, username, password, role, full_name FROM users WHERE username = ?");
$stmt->execute([$user]);
$u = $stmt->fetch();

if (!$u) {
    echo "RESULTADO: Usuario NO encontrado en la tabla users.\n";
    exit;
}

echo "Usuario encontrado:\n";
echo "id: " . $u['id'] . "\n";
echo "username: " . $u['username'] . "\n";
echo "role: " . $u['role'] . "\n";
echo "full_name: " . ($u['full_name'] ?? '') . "\n";
echo "password (hash stored): " . $u['password'] . "\n\n";

$verify = password_verify($pass, $u['password']) ? 'OK (password_verify devuelve TRUE)' : 'FALLA (password_verify devuelve FALSE)';
echo "Comparando con la contraseña que enviaste ($pass): $verify\n\n";

// también probamos password_needs_rehash por si hay problema con el cost/algoritmo
if (password_verify($pass, $u['password'])) {
    if (password_needs_rehash($u['password'], PASSWORD_DEFAULT)) {
        echo "Nota: El hash necesita rehash. Sería bueno reescribir la contraseña con password_hash().\n";
    } else {
        echo "Hash OK, no necesita rehash.\n";
    }
}

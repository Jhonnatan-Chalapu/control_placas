<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT id, username, password, role, full_name FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    header('Location: index.php?error=' . urlencode('Usuario o contraseña incorrectos'));
    exit;
}

// login ok
$_SESSION['user'] = [
    'id' => $user['id'],
    'username' => $user['username'],
    'role' => $user['role'],
    'full_name' => $user['full_name']
];

if ($user['role'] === 'admin') header('Location: admin_dashboard.php');
else header('Location: operator_dashboard.php');
exit;

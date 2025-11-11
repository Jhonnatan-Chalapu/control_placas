<?php
require 'config.php';
require_login();
$q = $_GET['q'] ?? '';
$q = trim($q);

if ($q === '') {
    $stmt = $pdo->query("SELECT * FROM vehicles ORDER BY created_at DESC LIMIT 200");
    $rows = $stmt->fetchAll();
    echo json_encode($rows);
    exit;
}

// buscar por placa o dueño
$stmt = $pdo->prepare("SELECT * FROM vehicles WHERE plate LIKE ? OR owner_name LIKE ? ORDER BY created_at DESC LIMIT 200");
$like = '%'.$q.'%';
$stmt->execute([$like, $like]);
echo json_encode($stmt->fetchAll());

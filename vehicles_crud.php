<?php
require 'config.php';
require_login();
if ($_SESSION['user']['role'] !== 'admin') {
    http_response_code(403); echo json_encode(['success'=>false,'message'=>'No autorizado']); exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? null;
header('Content-Type: application/json');

if ($action === 'create' && $method === 'POST') {
    $plate = strtoupper(trim($_POST['plate']));
    $type = $_POST['vehicle_type'] ?? 'auto';
    $owner = $_POST['owner_name'] ?? null;
    $phone = $_POST['owner_phone'] ?? null;
    $authorized = isset($_POST['authorized']) ? (int)$_POST['authorized'] : 0;
    try {
        $stmt = $pdo->prepare("INSERT INTO vehicles (plate, vehicle_type, owner_name, owner_phone, authorized) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$plate, $type, $owner, $phone, $authorized]);
        echo json_encode(['success'=>true,'message'=>'Vehículo creado']);
    } catch (Exception $e) {
        echo json_encode(['success'=>false,'message'=>'Error: '.$e->getMessage()]);
    }
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if ($action === 'delete' && $method === 'POST') {
    $id = $input['id'] ?? null;
    if (!$id) { echo json_encode(['success'=>false,'message'=>'ID requerido']); exit; }
    $stmt = $pdo->prepare("DELETE FROM vehicles WHERE id = ?");
    $stmt->execute([$id]);
    echo json_encode(['success'=>true,'message'=>'Eliminado']);
    exit;
}
if ($action === 'update' && $method === 'POST') {
    $id = $input['id'] ?? null;
    $plate = isset($input['plate']) ? strtoupper(trim($input['plate'])) : null;
    if (!$id || !$plate) { echo json_encode(['success'=>false,'message'=>'Faltan datos']); exit; }
    $stmt = $pdo->prepare("UPDATE vehicles SET plate = ? WHERE id = ?");
    $stmt->execute([$plate, $id]);
    echo json_encode(['success'=>true,'message'=>'Actualizado']);
    exit;
}

echo json_encode(['success'=>false,'message'=>'Acción no válida']);

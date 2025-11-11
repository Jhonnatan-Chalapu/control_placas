<?php
require 'config.php';
require_login();
header('Content-Type: application/json');

$body = json_decode(file_get_contents('php://input'), true);

// Si es apertura manual por botón (manual=1)
if (!empty($body['manual'])) {
    $open = !empty($body['open']);
    // registrar action manual_open
    $stmt = $pdo->prepare("INSERT INTO access_logs (vehicle_id, plate, event_type, source, user_id) VALUES (NULL, ?, 'manual_open', 'manual', ?)");
    $plate_label = $open ? 'MANUAL_OPEN' : 'MANUAL_CLOSE';
    $stmt->execute([$plate_label, $_SESSION['user']['id']]);
    echo json_encode(['success'=>true,'message'=> $open ? 'Barrera abierta (simulado)':'Barrera cerrada (simulado)']);
    exit;
}

// Si es una simulación con placa (simulated read)
if (!empty($body['simulated']) && !empty($body['plate'])) {
    $plate = strtoupper(trim($body['plate']));
    // buscar vehicle
    $st = $pdo->prepare("SELECT * FROM vehicles WHERE plate = ?");
    $st->execute([$plate]);
    $v = $st->fetch();
    if ($v && $v['authorized']) {
        // registrar entry automáticamente (puedes alternar entry/exit según lógica; simplificamos como entry)
        $ins = $pdo->prepare("INSERT INTO access_logs (vehicle_id, plate, event_type, source, user_id) VALUES (?, ?, 'entry', 'camera', NULL)");
        $ins->execute([$v['id'], $plate]);
        echo json_encode(['success'=>true,'message'=>"Placa autorizada. Barrera levantada (simulado)."]);
    } else {
        // registrar denied
        $ins = $pdo->prepare("INSERT INTO access_logs (vehicle_id, plate, event_type, source, user_id) VALUES (NULL, ?, 'denied', 'camera', NULL)");
        $ins->execute([$plate]);
        echo json_encode(['success'=>false,'message'=>"Placa no autorizada. Acceso denegado."]);
    }
    exit;
}

echo json_encode(['success'=>false,'message'=>'Solicitud inválida']);

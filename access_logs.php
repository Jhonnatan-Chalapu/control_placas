<?php
require 'config.php';
require_login();

$stmt = $pdo->query("SELECT al.*, u.username as actor FROM access_logs al LEFT JOIN users u ON al.user_id = u.id ORDER BY al.timestamp DESC LIMIT 500");
$rows = $stmt->fetchAll();
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Registros</title>
<link rel="stylesheet" href="assets/styles.css">
</head><body>
<div class="container">
  <h2>Registros de Acceso</h2>
  <a href="<?= $_SESSION['user']['role']==='admin'?'admin_dashboard.php':'operator_dashboard.php' ?>">Volver</a> | <a href="logout.php">Salir</a>
  <table class="table"><thead><tr><th>Placa</th><th>Evento</th><th>Fuente</th><th>Usuario</th><th>Fecha</th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?=htmlspecialchars($r['plate'])?></td>
      <td><?=htmlspecialchars($r['event_type'])?></td>
      <td><?=htmlspecialchars($r['source'])?></td>
      <td><?=htmlspecialchars($r['actor'] ?? 'Sistema')?></td>
      <td><?=htmlspecialchars($r['timestamp'])?></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
</div>
</body></html>

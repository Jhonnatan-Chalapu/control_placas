<!-- index.php -->
<?php
require 'config.php';
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'admin') header('Location: admin_dashboard.php');
    else header('Location: operator_dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Login - Control Placas</title>
<link rel="stylesheet" href="assets/styles.css">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Optional: Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

</head>
<body>
<div class="login-card">
  <h2>Control de Acceso - Login</h2>
  <?php if(isset($_GET['error'])): ?>
    <div class="error"><?=htmlspecialchars($_GET['error'])?></div>
  <?php endif; ?>
  <form action="login.php" method="post">
    <label>Usuario</label>
    <input type="text" name="username" required>
    <label>Contraseña</label>
    <input type="password" name="password" required>
    <button type="submit">Entrar</button>
  </form>
</div>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

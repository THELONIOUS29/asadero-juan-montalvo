<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: VLogin.php"); exit;
}

require_once __DIR__ . '/../Repository/UsuarioRepository.php';
$repo = new UsuarioRepository();

require_once __DIR__ . '/../Config/conexion.php';
$conn = (new Conexion())->conectar();
$result = $conn->query("SELECT id_usuario, nombre_usuario, correo_usuario, rol, fecha_registro FROM usuarios ORDER BY id_usuario DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Usuarios - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/estilos.css" rel="stylesheet">
</head>
<body>
  <?php include 'partials/sidebarAdmin.php'; ?>

  <div class="main-content">
    <div class="container">
      <h2 class="mb-4">👥 Lista de Usuarios</h2>
      <table class="table table-striped text-center">
        <thead class="table-dark">
          <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Rol</th><th>Fecha</th></tr>
        </thead>
        <tbody>
          <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id_usuario'] ?></td>
            <td><?= htmlspecialchars($row['nombre_usuario']) ?></td>
            <td><?= htmlspecialchars($row['correo_usuario']) ?></td>
            <td><?= $row['rol'] ?></td>
            <td><?= $row['fecha_registro'] ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>

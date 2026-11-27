<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: VLogin.php");
    exit;
}

$titulo = "Gestión de Platos";
$rol = 'admin';

require_once __DIR__ . '/../Repository/PlatoRepository.php';
$repo = new PlatoRepository();
$platos = $repo->getAllPlatos();

ob_start();
?>

<div class="container-fluid">
  <h3 class="mb-4 fw-bold text-primary text-center">🍗 Gestión de Platos</h3>
  <div class="text-end mb-3">
    <a href="VCrearPlato.php" class="btn btn-primary">Registrar Plato</a>
  </div>

  <table class="table table-hover shadow-sm bg-white rounded">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Descripción</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($platos as $p): ?>
        <tr>
          <td><?= $p['id_plato'] ?></td>
          <td><?= htmlspecialchars($p['nombre_plato']) ?></td>
          <td>$<?= number_format($p['precio_base'], 2) ?></td>
          <td><?= htmlspecialchars($p['descripcion']) ?></td>
          <td>
            <a href="VEditarPlato.php?id=<?= $p['id_plato'] ?>" class="btn btn-warning btn-sm">Editar</a>
            <a href="../Controller/CEliminarPlato.php?id=<?= $p['id_plato'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este plato?')">Eliminar</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . '/layouts/layout.php';
?>

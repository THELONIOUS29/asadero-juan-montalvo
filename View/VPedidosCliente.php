<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: VLogin.php");
    exit;
}

$titulo = "Mis Pedidos";
$rol = 'cliente';

// Aquí podrías obtener los pedidos desde la base de datos
require_once __DIR__ . '/../Repository/PedidoRepository.php';
$repo = new PedidoRepository();
$pedidos = $repo->getPedidosPorUsuario($_SESSION['id_usuario']);

ob_start();
?>

<div class="container-fluid">
  <h3 class="mb-4 fw-bold text-primary text-center">📦 Mis Pedidos</h3>

  <?php if (empty($pedidos)): ?>
    <p class="text-center text-muted">Aún no has realizado ningún pedido.</p>
  <?php else: ?>
    <table class="table table-hover shadow-sm bg-white rounded">
      <thead class="table-primary">
        <tr>
          <th>ID Pedido</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pedidos as $p): ?>
          <tr>
            <td><?= $p['id_pedido'] ?></td>
            <td><?= $p['fecha_pedido'] ?></td>
            <td><?= htmlspecialchars($p['nombre_estado']) ?></td>
            <td>$<?= number_format($p['total'], 2) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . '/layouts/layout.php';
?>

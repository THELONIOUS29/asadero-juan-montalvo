<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: VLogin.php");
    exit;
}

$titulo = "Pedidos – Admin";
$rol = 'admin';

require_once __DIR__ . '/../Repository/PedidoRepository.php';
$repo = new PedidoRepository();
$pedidos = $repo->getTodosPedidos();

ob_start();
?>

<div class="container-fluid">
  <h3 class="mb-4 fw-bold text-primary text-center">📦 Pedidos Recibidos</h3>

  <?php if (empty($pedidos)): ?>
    <p class="text-center text-muted">No hay pedidos registrados.</p>
  <?php else: ?>
    <table class="table table-hover shadow-sm bg-white rounded">
      <thead class="table-primary">
        <tr>
          <th>ID Pedido</th>
          <th>Cliente</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Total</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pedidos as $p): ?>
          <tr>
            <td><?= $p['id_pedido'] ?></td>
            <td><?= htmlspecialchars($p['nombre_usuario']) ?></td>
            <td><?= $p['fecha_pedido'] ?></td>
            <td><?= htmlspecialchars($p['nombre_estado']) ?></td>
            <td>$<?= number_format($p['total'], 2) ?></td>
<td>
  <form action="../Controller/CActualizarEstadoPedido.php" method="POST" class="d-flex gap-2 align-items-center">
    <input type="hidden" name="id_pedido" value="<?= $p['id_pedido'] ?>">
    <select name="nuevo_estado" class="form-select form-select-sm">
      <option value="1" <?= ($p['nombre_estado'] == 'Pendiente') ? 'selected' : '' ?>>Pendiente</option>
      <option value="2" <?= ($p['nombre_estado'] == 'En preparación') ? 'selected' : '' ?>>En preparación</option>
      <option value="3" <?= ($p['nombre_estado'] == 'En entrega') ? 'selected' : '' ?>>En entrega</option>
      <option value="4" <?= ($p['nombre_estado'] == 'Entregado') ? 'selected' : '' ?>>Entregado</option>
      <option value="5" <?= ($p['nombre_estado'] == 'Cancelado') ? 'selected' : '' ?>>Cancelado</option>
    </select>
    <button class="btn btn-success btn-sm">Guardar</button>
  </form>
</td>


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

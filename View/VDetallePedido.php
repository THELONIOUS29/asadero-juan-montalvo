<?php
session_start();
require_once __DIR__ . '/../Repository/PedidoRepository.php';
$repo = new PedidoRepository();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$data = $repo->getPedidoConItems($id);
if (!$data) { echo "<script>alert('Pedido no encontrado');window.history.back();</script>"; exit; }
$pedido = $data['pedido']; $items = $data['items'];
?>
<!DOCTYPE html><html lang="es"><head>
<meta charset="UTF-8"><title>Detalle Pedido #<?= $pedido['id_pedido'] ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body class="bg-light">
<div class="container mt-4 p-4 bg-white rounded shadow">
  <h3>Pedido #<?= $pedido['id_pedido'] ?> — <?= htmlspecialchars($pedido['nombre_estado']) ?></h3>
  <p><b>Cliente:</b> <?= htmlspecialchars($pedido['nombre_usuario']) ?> — <b>Fecha:</b> <?= $pedido['fecha_pedido'] ?></p>
  <table class="table table-bordered text-center">
    <thead class="table-dark">
      <tr><th>Plato</th><th>Cant.</th><th>Precio</th><th>Subtotal</th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= htmlspecialchars($it['nombre_plato']) ?></td>
          <td><?= $it['cantidad'] ?></td>
          <td>$<?= number_format($it['precio_unit'], 2) ?></td>
          <td>$<?= number_format($it['subtotal'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <h4 class="text-end">Total: $<?= number_format($pedido['total'], 2) ?></h4>
  <div class="text-end">
    <a href="VPedidosCliente.php" class="btn btn-secondary">Volver</a>
  </div>
</div>
</body></html>

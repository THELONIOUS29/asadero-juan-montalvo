<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: VLogin.php");
    exit;
}

$titulo = "Carrito de Compras";
$rol = 'cliente';

// Aquí puedes obtener el carrito de la sesión
$carrito = $_SESSION['carrito'] ?? [];

ob_start();
?>

<div class="container-fluid">
  <h3 class="mb-4 fw-bold text-primary text-center">🛒 Carrito de Compras</h3>

  <?php if (empty($carrito)): ?>
    <p class="text-center text-muted">Tu carrito está vacío.</p>
  <?php else: ?>
    <table class="table table-hover shadow-sm bg-white rounded">
      <thead class="table-primary">
        <tr>
          <th>Plato</th>
          <th>Cantidad</th>
          <th>Precio</th>
          <th>Total</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $total = 0;
        foreach ($carrito as $item):
          $subtotal = $item['precio'] * $item['cantidad'];
          $total += $subtotal;
        ?>
          <tr>
            <td><?= htmlspecialchars($item['nombre']) ?></td>
            <td><?= $item['cantidad'] ?></td>
            <td>$<?= number_format($item['precio'], 2) ?></td>
            <td>$<?= number_format($subtotal, 2) ?></td>
            <td><a href="../Model/MRemoveFromCart.php?id=<?= $item['id_plato'] ?>" class="btn btn-danger btn-sm">Eliminar</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="text-end">
      <h4 class="fw-bold">Total: $<?= number_format($total, 2) ?></h4>
      <a href="../Model/MCheckout.php" class="btn btn-success mt-3">Confirmar Pedido</a>
    </div>
  <?php endif; ?>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . '/layouts/layout.php';
?>

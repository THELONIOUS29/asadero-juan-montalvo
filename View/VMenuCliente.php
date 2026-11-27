<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: VLogin.php");
    exit;
}

$titulo = "Menú – Cliente";
$rol = 'cliente';

require_once __DIR__ . '/../Repository/PlatoRepository.php';
$repo = new PlatoRepository();
$platos = $repo->getAllPlatos();

ob_start();
?>

<div class="container-fluid">
  <h3 class="mb-4 fw-bold text-primary text-center">🍽 Menú de Platos</h3>

  <div class="text-end mb-4">
    <a href="VCarrito.php" class="btn btn-primary">
      <i class="fas fa-shopping-cart"></i> Ver Carrito
    </a>
  </div>

  <div class="row g-4">
    <?php if (empty($platos)): ?>
      <p class="text-center text-muted">No hay platos disponibles en este momento.</p>
    <?php else: ?>
      <?php foreach ($platos as $p): ?>
        <div class="col-lg-3 col-md-4 col-sm-6">
          <div class="card h-100 shadow-sm border-0">
            <?php if (!empty($p['foto_plato'])): ?>
              <img src="data:image/jpeg;base64,<?= base64_encode($p['foto_plato']) ?>" class="card-img-top" alt="Plato">
            <?php else: ?>
              <div class="p-5 text-center bg-light">Sin imagen</div>
            <?php endif; ?>

            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-semibold"><?= htmlspecialchars($p['nombre_plato']) ?></h5>
              <p class="card-text text-muted flex-grow-1"><?= htmlspecialchars($p['descripcion']) ?></p>
              <p class="fw-bold text-primary mb-2">$<?= number_format($p['precio_base'], 2) ?></p>

              <form action="../Model/MAddToCart.php" method="POST" class="d-flex gap-2">
                <input type="hidden" name="id_plato" value="<?= $p['id_plato'] ?>">
                <input type="number" name="cantidad" min="1" value="1" class="form-control text-center" style="width:60px; height:38px; font-size:16px;">
                <button class="btn btn-success flex-grow-1" style="width: 30px; height: 40px;" >Agregar</button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php
$contenido = ob_get_clean();
include __DIR__ . '/layouts/layout.php';
?>

<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: VLogin.php");
    exit;
}

$titulo = "Panel Admin – Asadero Juan Montalvo";
$rol = 'admin';

ob_start();
?>
<div class="container-fluid">
  <div class="text-center mb-5">
    <h1 class="fw-bold text-primary">👑 Bienvenido, <?= htmlspecialchars($_SESSION['nombre_usuario']) ?></h1>
    <p class="lead text-secondary">Administra el sistema desde el panel lateral o los accesos rápidos.</p>
  </div>

  <div class="row g-4 justify-content-center">
    <div class="col-md-4 col-sm-6">
      <div class="card text-center p-4 border-0 shadow-sm">
        <div class="mb-3 display-5">🍗</div>
        <h4 class="fw-semibold text-dark">Platos</h4>
        <p class="text-muted small">Agrega, edita o elimina platos del menú.</p>
        <a href="VListarPlatos.php" class="btn btn-primary w-100">Gestionar</a>
      </div>
    </div>

    <div class="col-md-4 col-sm-6">
      <div class="card text-center p-4 border-0 shadow-sm">
        <div class="mb-3 display-5">📦</div>
        <h4 class="fw-semibold text-dark">Pedidos</h4>
        <p class="text-muted small">Consulta y administra los pedidos activos.</p>
        <a href="VPedidosAdmin.php" class="btn btn-primary w-100">Ver Pedidos</a>
      </div>
    </div>

    <div class="col-md-4 col-sm-6">
      <div class="card text-center p-4 border-0 shadow-sm">
        <div class="mb-3 display-5">👥</div>
        <h4 class="fw-semibold text-dark">Usuarios</h4>
        <p class="text-muted small">Gestiona las cuentas registradas en el sistema.</p>
        <a href="VListarUsuarios.php" class="btn btn-primary w-100">Ver Usuarios</a>
      </div>
    </div>
  </div>
</div>
<?php
$contenido = ob_get_clean();
include __DIR__ . '/layouts/layout.php';

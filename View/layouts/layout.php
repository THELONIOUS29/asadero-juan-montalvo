<?php
include __DIR__ . '/../partials/header.php';

// Sidebar según rol
if ($rol === 'admin') {
    include __DIR__ . '/../partials/sidebarAdmin.php';
} elseif ($rol === 'cliente') {
    include __DIR__ . '/../partials/sidebarCliente.php';
}
?>

<!-- 🔹 CONTENIDO PRINCIPAL -->
<div class="main-content">
  <?= $contenido ?>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>

<?php
require_once __DIR__ . '/../Repository/PlatoRepository.php';
$repo = new PlatoRepository();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID inválido');window.location.href='VListarPlatos.php';</script>";
    exit;
}

$plato = $repo->getPlatoById($id);
if (!$plato) {
    echo "<script>alert('Plato no encontrado');window.location.href='VListarPlatos.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Plato - Asadero Juan Montalvo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white rounded shadow">
    <h2 class="text-center text-warning mb-4">Editar Plato</h2>

    <form action="../Model/MUpdatePlato.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_plato" value="<?= $plato['id_plato'] ?>">

        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre_plato" value="<?= htmlspecialchars($plato['nombre_plato']) ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3" required><?= htmlspecialchars($plato['descripcion']) ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Precio Base ($)</label>
            <input type="number" step="0.01" name="precio_base" value="<?= $plato['precio_base'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Categoría</label>
            <select name="categoria" class="form-select">
                <option value="Desayuno" <?= $plato['categoria']=='Desayuno'?'selected':'' ?>>Desayuno</option>
                <option value="Almuerzo" <?= $plato['categoria']=='Almuerzo'?'selected':'' ?>>Almuerzo</option>
                <option value="Merienda" <?= $plato['categoria']=='Merienda'?'selected':'' ?>>Merienda</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen actual</label><br>
            <?php if ($plato['foto_plato']): ?>
                <img src="data:image/jpeg;base64,<?= base64_encode($plato['foto_plato']) ?>" width="100">
            <?php else: ?>
                <em>Sin imagen</em>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Actualizar Imagen</label>
            <input type="file" name="foto_plato" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-warning w-100">Guardar Cambios</button>
    </form>

    <div class="mt-3 text-center">
        <a href="VListarPlatos.php" class="btn btn-secondary">Volver</a>
    </div>
</div>
</body>
</html>

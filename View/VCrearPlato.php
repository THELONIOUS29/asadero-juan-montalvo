<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Plato - Asadero Juan Montalvo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5 p-4 bg-white rounded shadow">
    <h2 class="text-center text-primary mb-4">Agregar Nuevo Plato</h2>

    <form action="../Model/MCreatePlato.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nombre del Plato</label>
            <input type="text" name="nombre_plato" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" rows="3" class="form-control" required></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Precio Base ($)</label>
                <input type="number" step="0.01" name="precio_base" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Categoría</label>
                <select name="categoria" class="form-select">
                    <option value="Desayuno">Desayuno</option>
                    <option value="Almuerzo" selected>Almuerzo</option>
                    <option value="Merienda">Merienda</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto del Plato</label>
            <input type="file" name="foto_plato" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary w-100">Guardar Plato</button>
    </form>

    <div class="mt-3 text-center">
        <a href="VListarPlatos.php" class="btn btn-secondary">Ver Lista de Platos</a>
    </div>
</div>
</body>
</html>

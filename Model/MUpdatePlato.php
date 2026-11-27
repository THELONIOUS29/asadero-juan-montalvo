<?php
// Model/MUpdatePlato.php
require_once __DIR__ . '/../Repository/PlatoRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id          = intval($_POST['id_plato']);
        $nombre      = trim($_POST['nombre_plato']);
        $descripcion = trim($_POST['descripcion']);
        $precio_base = floatval($_POST['precio_base']);
        $categoria   = $_POST['categoria'] ?? 'Almuerzo';
        $fotoData    = null;

        // Validaciones
        if ($id <= 0) throw new Exception("ID inválido.");
        if (strlen($nombre) < 3) throw new Exception("El nombre debe tener al menos 3 caracteres.");
        if (strlen($descripcion) < 10) throw new Exception("La descripción debe tener al menos 10 caracteres.");
        if ($precio_base < 2 || $precio_base > 50) throw new Exception("El precio debe estar entre $2 y $50.");

        // Imagen (opcional)
        if (!empty($_FILES['foto_plato']['tmp_name']) && $_FILES['foto_plato']['error'] === 0) {
            $fotoData = file_get_contents($_FILES['foto_plato']['tmp_name']);
        }

        // Actualizar plato
        $repo = new PlatoRepository();
        $repo->updatePlato($id, $nombre, $descripcion, $precio_base, $categoria, $fotoData);

        echo "<script>alert('✅ Plato actualizado correctamente.');window.location.href='../View/VListarPlatos.php';</script>";

    } catch (Exception $e) {
        echo "<script>alert('❌ " . $e->getMessage() . "');window.history.back();</script>";
    }
}
?>

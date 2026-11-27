<?php
// Model/MCreatePlato.php
require_once __DIR__ . '/../Repository/PlatoRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nombre      = trim($_POST['nombre_plato']);
        $descripcion = trim($_POST['descripcion']);
        $precio_base = floatval($_POST['precio_base']);
        $categoria   = $_POST['categoria'] ?? 'Almuerzo';
        $fotoData    = null;

        // Validaciones básicas
        if (strlen($nombre) < 3) throw new Exception("El nombre debe tener al menos 3 caracteres.");
        if (strlen($descripcion) < 10) throw new Exception("La descripción debe tener al menos 10 caracteres.");
        if ($precio_base < 2 || $precio_base > 50) throw new Exception("El precio base debe estar entre $2 y $50.");

        // Procesar imagen
        if (!empty($_FILES['foto_plato']['tmp_name']) && $_FILES['foto_plato']['error'] === 0) {
            $fotoData = file_get_contents($_FILES['foto_plato']['tmp_name']);
        }

        // Crear plato
        $repo = new PlatoRepository();
        $repo->createPlato($nombre, $descripcion, $precio_base, $categoria, $fotoData);

        echo "<script>alert('✅ Plato agregado correctamente');window.location.href='../View/VListarPlatos.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('❌ " . $e->getMessage() . "');window.history.back();</script>";
    }
}
?>

<?php
// Model/MDeletePlato.php
require_once __DIR__ . '/../Repository/PlatoRepository.php';

if (isset($_GET['id'])) {
    try {
        $id = intval($_GET['id']);
        if ($id <= 0) throw new Exception("ID inválido.");

        $repo = new PlatoRepository();
        $repo->deletePlato($id);

        echo "<script>alert('✅ Plato eliminado correctamente.');window.location.href='../View/VListarPlatos.php';</script>";

    } catch (Exception $e) {
        echo "<script>alert('❌ " . $e->getMessage() . "');window.location.href='../View/VListarPlatos.php';</script>";
    }
} else {
    echo "<script>alert('No se recibió un ID.');window.location.href='../View/VListarPlatos.php';</script>";
}
?>

<?php
require_once __DIR__ . '/../Repository/PedidoRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idPedido = intval($_POST['id_pedido']);
    $nuevoEstado = intval($_POST['nuevo_estado']);

    try {
        $repo = new PedidoRepository();
        $repo->actualizarEstado($idPedido, $nuevoEstado);
        header("Location: ../View/VPedidosAdmin.php?ok=1");
    } catch (Exception $e) {
        header("Location: ../View/VPedidosAdmin.php?error=" . urlencode($e->getMessage()));
    }
    exit;
}

<?php
session_start();
require_once __DIR__ . '/../Repository/PedidoRepository.php';
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header("Location: ../View/VLogin.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $id = intval($_POST['id_pedido']);
        $estado = intval($_POST['estado_id']);
        $repo = new PedidoRepository();
        $repo->actualizarEstado($id, $estado);
        echo "<script>alert('Estado actualizado');window.location.href='../View/VPedidosAdmin.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('".$e->getMessage()."');window.history.back();</script>";
    }
}

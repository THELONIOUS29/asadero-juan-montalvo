<?php
session_start();
require_once __DIR__ . '/../Repository/PedidoRepository.php';
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'cliente') { header("Location: ../View/VLogin.php"); exit; }

if (isset($_GET['id'])) {
    try {
        $id = intval($_GET['id']);
        $repo = new PedidoRepository();
        $repo->cancelarPedido($id);
        echo "<script>alert('Pedido cancelado');window.location.href='../View/VPedidosCliente.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('".$e->getMessage()."');window.history.back();</script>";
    }
}

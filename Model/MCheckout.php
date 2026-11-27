<?php
session_start();
require_once __DIR__ . '/../Repository/PedidoRepository.php';

if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../View/VLogin.php"); exit;
}

if (empty($_SESSION['carrito'])) {
    echo "<script>alert('Tu carrito está vacío');window.location.href='../View/VMenuCliente.php';</script>";
    exit;
}

$idUsuario = $_SESSION['id_usuario'];
$items = [];
foreach ($_SESSION['carrito'] as $it) {
    $items[] = [
        'id_plato' => $it['id_plato'],
        'cantidad' => $it['cantidad'],
        'precio'   => $it['precio'] // precio_base al momento del pedido
    ];
}

try {
    $repo = new PedidoRepository();
    $idPedido = $repo->crearPedidoConItems($idUsuario, $items);
    // limpiar carrito
    $_SESSION['carrito'] = [];
    echo "<script>alert('✅ Pedido #$idPedido creado correctamente');window.location.href='../View/VPedidosCliente.php';</script>";
} catch (Exception $e) {
    echo "<script>alert('❌ ".$e->getMessage()."');window.history.back();</script>";
}

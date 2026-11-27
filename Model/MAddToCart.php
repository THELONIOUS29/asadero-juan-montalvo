<?php
session_start();
require_once __DIR__ . '/../Repository/PlatoRepository.php';

if (isset($_POST['id_plato'], $_POST['cantidad'])) {
    $id = intval($_POST['id_plato']);
    $cant = max(1, intval($_POST['cantidad']));

    $repo = new PlatoRepository();
    $plato = $repo->getPlatoById($id);
    if (!$plato) {
        echo "<script>alert('Plato no encontrado');window.history.back();</script>";
        exit;
    }

    // precio unitario desde BD
    $item = [
        'id_plato' => $plato['id_plato'],
        'nombre'   => $plato['nombre_plato'],
        'precio'   => floatval($plato['precio_base']),
        'cantidad' => $cant
    ];

    if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];
    // Si ya existe, sumar cantidades
    $encontrado = false;
    foreach ($_SESSION['carrito'] as &$it) {
        if ($it['id_plato'] == $item['id_plato']) {
            $it['cantidad'] += $item['cantidad'];
            $encontrado = true; break;
        }
    }
    if (!$encontrado) $_SESSION['carrito'][] = $item;

    header("Location: ../View/VCarrito.php");
    exit;
}

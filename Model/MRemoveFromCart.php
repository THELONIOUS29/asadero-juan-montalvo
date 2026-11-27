<?php
session_start();
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array_values(array_filter($_SESSION['carrito'], fn($it) => $it['id_plato'] != $id));
    }
}
header("Location: ../View/VCarrito.php");
exit;

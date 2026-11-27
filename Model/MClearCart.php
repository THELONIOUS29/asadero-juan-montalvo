<?php
session_start();
$_SESSION['carrito'] = [];
header("Location: ../View/VCarrito.php");
exit;

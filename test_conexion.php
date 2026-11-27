<?php
require_once "Config/conexion.php";

$conexion = new Conexion();
$conn = $conexion->conectar();

if ($conn) {
    echo "✅ Conexión exitosa con la base de datos.";
    $conn->close();
}
?>

<?php
// Model/MLogin.php
require_once __DIR__ . '/../Repository/UsuarioRepository.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $correo = trim($_POST['correo_usuario']);
        $password = trim($_POST['password_usuario']);

        $repo = new UsuarioRepository();
        $usuario = $repo->loginUsuario($correo, $password);

        // Guardar sesión
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
        $_SESSION['rol'] = $usuario['rol'];

        if ($usuario['rol'] === 'admin') {
            header("Location: ../View/VPanelAdmin.php");
        } else {
            header("Location: ../View/VPanelCliente.php");
        }
        exit;
    } catch (Exception $e) {
        echo "<script>alert('❌ " . $e->getMessage() . "');window.history.back();</script>";
    }
}
?>

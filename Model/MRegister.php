<?php
// Model/MRegister.php
require_once __DIR__ . '/../Repository/UsuarioRepository.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nombre    = trim($_POST['nombre_usuario']);
        $correo    = trim($_POST['correo_usuario']);
        $password  = trim($_POST['password_usuario']);
        $telefono  = trim($_POST['telefono_usuario']);
        $direccion = trim($_POST['direccion_usuario']);

        if (strlen($nombre) < 3) throw new Exception("El nombre debe tener al menos 3 caracteres.");
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) throw new Exception("Correo inválido.");
        if (strlen($password) < 5) throw new Exception("La contraseña debe tener al menos 5 caracteres.");

        $repo = new UsuarioRepository();
        $repo->registerUsuario($nombre, $correo, $password, $telefono, $direccion);

        echo "<script>alert('✅ Registro exitoso. Ahora puedes iniciar sesión.');window.location.href='../View/VLogin.php';</script>";
    } catch (Exception $e) {
        echo "<script>alert('❌ " . $e->getMessage() . "');window.history.back();</script>";
    }
}
?>

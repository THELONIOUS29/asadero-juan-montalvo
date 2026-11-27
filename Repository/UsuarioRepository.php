<?php
// Repository/UsuarioRepository.php
require_once 'BaseRepository.php';

class UsuarioRepository extends BaseRepository {

    // Registrar usuario
    public function registerUsuario($nombre, $correo, $password, $telefono, $direccion) {
        $conn = $this->getConnection();

        // Verificar si ya existe el correo
        $check = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo_usuario = ?");
        $check->bind_param("s", $correo);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            throw new Exception("El correo ya está registrado.");
        }
        $check->close();

        // Insertar usuario nuevo (rol por defecto: cliente)
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre_usuario, correo_usuario, password_usuario, telefono_usuario, direccion_usuario, rol)
                                VALUES (?, ?, ?, ?, ?, 'cliente')");
        $stmt->bind_param("sssss", $nombre, $correo, $hash, $telefono, $direccion);

        if (!$stmt->execute()) {
            throw new Exception("Error al registrar: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return true;
    }

    // Verificar login
    public function loginUsuario($correo, $password) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo_usuario = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $res = $stmt->get_result();
        $usuario = $res->fetch_assoc();

        if (!$usuario) {
            throw new Exception("Usuario no encontrado.");
        }

        // Verificar contraseña
        if (!password_verify($password, $usuario['password_usuario'])) {
            throw new Exception("Contraseña incorrecta.");
        }

        $stmt->close();
        $conn->close();
        return $usuario;
    }
}
?>

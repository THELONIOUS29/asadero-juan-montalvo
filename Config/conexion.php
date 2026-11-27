<?php
// Config/conexion.php
// Los datos de conexión se leen de variables de entorno.
// Los valores por defecto corresponden a una instalación local de XAMPP.
class Conexion {
    private $host;
    private $usuario;
    private $password;
    private $base_datos;

    public function __construct() {
        $this->host       = getenv('DB_HOST') ?: 'localhost';
        $this->usuario    = getenv('DB_USER') ?: 'root';
        $this->password   = getenv('DB_PASSWORD') ?: '';
        $this->base_datos = getenv('DB_NAME') ?: 'asadero_juanmontalvo';
    }

    public function conectar() {
        $conexion = new mysqli($this->host, $this->usuario, $this->password, $this->base_datos);

        if ($conexion->connect_error) {
            die("Error de conexión con la base de datos.");
        }
        $conexion->set_charset('utf8mb4');
        return $conexion;
    }
}
?>

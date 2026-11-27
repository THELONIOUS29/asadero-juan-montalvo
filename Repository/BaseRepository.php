<?php
// Repository/BaseRepository.php
require_once __DIR__ . '/../Config/conexion.php';

class BaseRepository {
    protected $conexion;

    public function __construct() {
        $this->conexion = new Conexion();
    }

    protected function getConnection() {
        return $this->conexion->conectar();
    }
}
?>


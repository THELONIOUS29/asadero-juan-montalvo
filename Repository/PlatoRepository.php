<?php
// Repository/PlatoRepository.php
require_once 'BaseRepository.php';

class PlatoRepository extends BaseRepository {

    // CREATE
    public function createPlato($nombre, $descripcion, $precio_base, $categoria, $fotoData = null) {
        $conn = $this->getConnection();

        $sql = "INSERT INTO platos (nombre_plato, descripcion, precio_base, categoria, foto_plato)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdss", $nombre, $descripcion, $precio_base, $categoria, $fotoData);
        $stmt->send_long_data(4, $fotoData);

        if (!$stmt->execute()) {
            throw new Exception("Error al insertar: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return true;
    }

    // READ - Listar todos los platos
    public function getAllPlatos() {
        $conn = $this->getConnection();
        $sql = "SELECT * FROM platos ORDER BY id_plato DESC";
        $result = $conn->query($sql);

        $platos = [];
        if ($result && $result->num_rows > 0) {
            while ($fila = $result->fetch_assoc()) {
                $platos[] = $fila;
            }
        }
        $conn->close();
        return $platos;
    }

    // READ - Obtener un plato por ID
    public function getPlatoById($id) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare("SELECT * FROM platos WHERE id_plato = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $plato = $res->fetch_assoc();
        $stmt->close();
        $conn->close();
        return $plato;
    }

    // UPDATE
    public function updatePlato($id, $nombre, $descripcion, $precio_base, $categoria, $fotoData = null) {
        $conn = $this->getConnection();

        if ($fotoData) {
            $sql = "UPDATE platos SET nombre_plato=?, descripcion=?, precio_base=?, categoria=?, foto_plato=? WHERE id_plato=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdssi", $nombre, $descripcion, $precio_base, $categoria, $fotoData, $id);
            $stmt->send_long_data(4, $fotoData);
        } else {
            $sql = "UPDATE platos SET nombre_plato=?, descripcion=?, precio_base=?, categoria=? WHERE id_plato=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdsi", $nombre, $descripcion, $precio_base, $categoria, $id);
        }

        if (!$stmt->execute()) {
            throw new Exception("Error al actualizar: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return true;
    }

    // DELETE
    public function deletePlato($id) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare("DELETE FROM platos WHERE id_plato = ?");
        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {
            throw new Exception("Error al eliminar: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return true;
    }
}
?>

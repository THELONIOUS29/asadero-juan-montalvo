<?php
require_once 'BaseRepository.php';

class PedidoRepository extends BaseRepository {

    // Crear pedido con items (transacción)
    public function crearPedidoConItems($idUsuario, $items) {
        // $items = [ ['id_plato'=>X,'cantidad'=>Y,'precio'=>Z], ... ]
        $conn = $this->getConnection();
        $conn->begin_transaction();
        try {
            // Cabecera
            $stmt = $conn->prepare("INSERT INTO pedidos (id_usuario, estado_id, total) VALUES (?, 1, 0)");
            $stmt->bind_param("i", $idUsuario);
            if (!$stmt->execute()) throw new Exception("Error cabecera: ".$stmt->error);
            $idPedido = $conn->insert_id;
            $stmt->close();

            // Detalle
            $total = 0;
            $stmtItem = $conn->prepare("INSERT INTO pedido_items (id_pedido, id_plato, cantidad, precio_unit, subtotal) VALUES (?, ?, ?, ?, ?)");
            foreach ($items as $it) {
                $subtotal = $it['cantidad'] * $it['precio'];
                $total += $subtotal;
                $stmtItem->bind_param("iiidd", $idPedido, $it['id_plato'], $it['cantidad'], $it['precio'], $subtotal);
                if (!$stmtItem->execute()) throw new Exception("Error detalle: ".$stmtItem->error);
            }
            $stmtItem->close();

            // Actualizar total
            $stmtTot = $conn->prepare("UPDATE pedidos SET total=? WHERE id_pedido=?");
            $stmtTot->bind_param("di", $total, $idPedido);
            if (!$stmtTot->execute()) throw new Exception("Error total: ".$stmtTot->error);
            $stmtTot->close();

            $conn->commit();
            $conn->close();
            return $idPedido;
        } catch (Exception $e) {
            $conn->rollback();
            $conn->close();
            throw $e;
        }
    }

    // Obtener pedido + items por ID
    public function getPedidoConItems($idPedido) {
        $conn = $this->getConnection();

        // Cabecera + estado + usuario
        $stmt = $conn->prepare(
            "SELECT p.*, u.nombre_usuario, e.nombre_estado
             FROM pedidos p
             JOIN usuarios u ON u.id_usuario=p.id_usuario
             JOIN pedido_estados e ON e.id_estado=p.estado_id
             WHERE p.id_pedido=?"
        );
        $stmt->bind_param("i", $idPedido);
        $stmt->execute();
        $res = $stmt->get_result();
        $pedido = $res->fetch_assoc();
        $stmt->close();

        if (!$pedido) { $conn->close(); return null; }

        // Items
        $stmt2 = $conn->prepare(
            "SELECT i.*, pl.nombre_plato
             FROM pedido_items i
             JOIN platos pl ON pl.id_plato = i.id_plato
             WHERE i.id_pedido=?"
        );
        $stmt2->bind_param("i", $idPedido);
        $stmt2->execute();
        $itemsRes = $stmt2->get_result();
        $items = [];
        while ($row = $itemsRes->fetch_assoc()) $items[] = $row;
        $stmt2->close();

        $conn->close();
        return ['pedido'=>$pedido, 'items'=>$items];
    }

    // Listar pedidos por usuario (cliente)
    public function getPedidosPorUsuario($idUsuario) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare(
            "SELECT p.id_pedido, p.fecha_pedido, p.total, e.nombre_estado
             FROM pedidos p
             JOIN pedido_estados e ON e.id_estado=p.estado_id
             WHERE p.id_usuario=?
             ORDER BY p.id_pedido DESC"
        );
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        $conn->close();
        return $rows;
    }

    // Listar todos (admin)
    public function getTodosPedidos() {
        $conn = $this->getConnection();
        $sql = "SELECT p.id_pedido, p.fecha_pedido, p.total, e.nombre_estado, u.nombre_usuario
                FROM pedidos p
                JOIN usuarios u ON u.id_usuario=p.id_usuario
                JOIN pedido_estados e ON e.id_estado=p.estado_id
                ORDER BY p.id_pedido DESC";
        $res = $conn->query($sql);
        $rows = [];
        if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
        $conn->close();
        return $rows;
    }

    // Cambiar estado (admin)
    public function actualizarEstado($idPedido, $nuevoEstadoId) {
        $conn = $this->getConnection();
        $stmt = $conn->prepare("UPDATE pedidos SET estado_id=? WHERE id_pedido=?");
        $stmt->bind_param("ii", $nuevoEstadoId, $idPedido);
        if (!$stmt->execute()) throw new Exception("Error estado: ".$stmt->error);
        $stmt->close();
        $conn->close();
        return true;
    }

    // Cancelar (cliente o admin)
    public function cancelarPedido($idPedido) {
        $conn = $this->getConnection();
        // 5 = Cancelado
        $estadoCancelado = 5;
        $stmt = $conn->prepare("UPDATE pedidos SET estado_id=? WHERE id_pedido=?");
        $stmt->bind_param("ii", $estadoCancelado, $idPedido);
        if (!$stmt->execute()) throw new Exception("Error cancelar: ".$stmt->error);
        $stmt->close();
        $conn->close();
        return true;
    }
}

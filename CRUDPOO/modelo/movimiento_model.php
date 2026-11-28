<?php
require_once __DIR__ . '/../bd/conexion.php';

class MovimientoModel {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->getConnection();
    }

    public function registrarEntrada($id_producto, $num_guia, $cantidad, $id_usuario) {
        try {
            $this->conn->beginTransaction();
            $stmt1 = $this->conn->prepare("UPDATE productos SET stock_actual = stock_actual + :cant WHERE id_producto = :id");
            $stmt1->execute([':cant' => $cantidad, ':id' => $id_producto]);

            $stmt2 = $this->conn->prepare("INSERT INTO movimiento_entrada (id_producto, num_guia, cantidad, id_usuario) VALUES (:id, :guia, :cant, :user)");
            $stmt2->execute([':id' => $id_producto, ':guia' => $num_guia, ':cant' => $cantidad, ':user' => $id_usuario]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function registrarSalida($id_producto, $destino, $cantidad, $id_usuario) {
        try {
            $this->conn->beginTransaction();
            $stmtCheck = $this->conn->prepare("SELECT stock_actual FROM productos WHERE id_producto = :id");
            $stmtCheck->execute([':id' => $id_producto]);
            $prod = $stmtCheck->fetch();

            if ($prod['stock_actual'] < $cantidad) {
                $this->conn->rollBack();
                return false;
            }

            $stmt1 = $this->conn->prepare("UPDATE productos SET stock_actual = stock_actual - :cant WHERE id_producto = :id");
            $stmt1->execute([':cant' => $cantidad, ':id' => $id_producto]);

            $stmt2 = $this->conn->prepare("INSERT INTO movimiento_salida (id_producto, destino, cantidad, id_usuario) VALUES (:id, :dest, :cant, :user)");
            $stmt2->execute([':id' => $id_producto, ':dest' => $destino, ':cant' => $cantidad, ':user' => $id_usuario]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function listarUsuarios() {
        $stmt = $this->conn->prepare("SELECT id_usuario, nombre, rol FROM usuarios ORDER BY nombre ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarMovimientos($buscar = '', $tipo = '', $id_usuario = '', $fecha_inicio = '', $fecha_fin = '') {
        $query = "SELECT * FROM (
                    SELECT 
                        e.id_entrada AS id_mov,
                        'ENTRADA' AS tipo,
                        p.codigo AS prod_codigo,
                        p.nombre AS prod_nombre,
                        e.num_guia AS detalle,
                        e.cantidad,
                        e.fecha,
                        u.id_usuario,
                        CONCAT(u.nombre, ' (', u.rol, ')') AS usuario_responsable
                    FROM movimiento_entrada e
                    INNER JOIN productos p ON e.id_producto = p.id_producto
                    INNER JOIN usuarios u ON e.id_usuario = u.id_usuario

                    UNION ALL

                    SELECT 
                        s.id_salida AS id_mov,
                        'SALIDA' AS tipo,
                        p.codigo AS prod_codigo,
                        p.nombre AS prod_nombre,
                        s.destino AS detalle,
                        s.cantidad,
                        s.fecha,
                        u.id_usuario,
                        CONCAT(u.nombre, ' (', u.rol, ')') AS usuario_responsable
                    FROM movimiento_salida s
                    INNER JOIN productos p ON s.id_producto = p.id_producto
                    INNER JOIN usuarios u ON s.id_usuario = u.id_usuario
                  ) AS kardex
                  WHERE 1=1";

        $params = [];

        if (!empty(trim($buscar))) {
            $query .= " AND (prod_codigo LIKE :buscar OR prod_nombre LIKE :buscar OR detalle LIKE :buscar)";
            $params[':buscar'] = '%' . trim($buscar) . '%';
        }

        if (!empty($tipo)) {
            $query .= " AND tipo = :tipo";
            $params[':tipo'] = $tipo;
        }

        if (!empty($id_usuario)) {
            $query .= " AND id_usuario = :id_usuario";
            $params[':id_usuario'] = $id_usuario;
        }

        if (!empty($fecha_inicio)) {
            $query .= " AND DATE(fecha) >= :fecha_inicio";
            $params[':fecha_inicio'] = $fecha_inicio;
        }

        if (!empty($fecha_fin)) {
            $query .= " AND DATE(fecha) <= :fecha_fin";
            $params[':fecha_fin'] = $fecha_fin;
        }

        $query .= " ORDER BY fecha DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }


}
?>
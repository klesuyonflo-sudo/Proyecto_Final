<?php
require_once __DIR__ . '/../bd/conexion.php';

class ProductoModel {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->getConnection();
    }

    public function listar() {
        $query = "SELECT p.*, c.nombre AS categoria_nombre FROM productos p 
                  JOIN categorias c ON p.id_categoria = c.id_categoria 
                  ORDER BY p.id_producto DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function buscarProductos($buscar = '', $id_categoria = '', $estado = '') {
        $query = "SELECT p.*, c.nombre AS categoria_nombre 
                  FROM productos p 
                  INNER JOIN categorias c ON p.id_categoria = c.id_categoria 
                  WHERE 1=1";
        $params = [];

        if (!empty(trim($buscar))) {
            $query .= " AND (p.codigo LIKE :buscar OR p.nombre LIKE :buscar OR p.ubicacion LIKE :buscar)";
            $params[':buscar'] = '%' . trim($buscar) . '%';
        }

        if (!empty($id_categoria)) {
            $query .= " AND p.id_categoria = :id_categoria";
            $params[':id_categoria'] = $id_categoria;
        }

        if ($estado === 'critico') {
            $query .= " AND p.stock_actual <= p.stock_minimo";
        } elseif ($estado === 'normal') {
            $query .= " AND p.stock_actual > p.stock_minimo";
        }

        $query .= " ORDER BY p.id_producto DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM productos WHERE id_producto = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function listarCriticos() {
        $query = "SELECT p.*, c.nombre AS categoria_nombre FROM productos p 
                  JOIN categorias c ON p.id_categoria = c.id_categoria 
                  WHERE p.stock_actual <= p.stock_minimo";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function crear($codigo, $nombre, $id_categoria, $ubicacion, $stock_actual, $stock_minimo) {
        $query = "INSERT INTO productos (codigo, nombre, id_categoria, ubicacion, stock_actual, stock_minimo) 
                  VALUES (:codigo, :nombre, :id_cat, :ubicacion, :stock_act, :stock_min)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':codigo'    => $codigo,
            ':nombre'    => $nombre,
            ':id_cat'    => $id_categoria,
            ':ubicacion' => $ubicacion,
            ':stock_act' => $stock_actual,
            ':stock_min' => $stock_minimo
        ]);
    }

    public function actualizar($id_producto, $codigo, $nombre, $id_categoria, $ubicacion, $stock_minimo) {
        $query = "UPDATE productos 
                  SET codigo = :codigo, nombre = :nombre, id_categoria = :id_cat, 
                      ubicacion = :ubicacion, stock_minimo = :stock_min 
                  WHERE id_producto = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':codigo'    => $codigo,
            ':nombre'    => $nombre,
            ':id_cat'    => $id_categoria,
            ':ubicacion' => $ubicacion,
            ':stock_min' => $stock_minimo,
            ':id'        => $id_producto
        ]);
    }

    public function eliminar($id_producto) {
        try {
            $query = "DELETE FROM productos WHERE id_producto = :id";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([':id' => $id_producto]);
        } catch (PDOException $e) {
            // Retorna false si el producto ya tiene entradas o salidas registradas (integridad referencial)
            return false;
        }
    }
}
?>
<?php
require_once __DIR__ . '/../bd/conexion.php';

class CategoriaModel {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->getConnection();
    }

    public function listar() {
        $stmt = $this->conn->prepare("SELECT * FROM categorias ORDER BY id_categoria DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function obtenerPorId($id) {
        $stmt = $this->conn->prepare("SELECT * FROM categorias WHERE id_categoria = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function crear($nombre) {
        try {
            $stmt = $this->conn->prepare("INSERT INTO categorias (nombre) VALUES (:nombre)");
            return $stmt->execute([':nombre' => trim($nombre)]);
        } catch (PDOException $e) {
            return false; // Evita caída si el nombre está duplicado
        }
    }

    public function actualizar($id, $nombre) {
        try {
            $stmt = $this->conn->prepare("UPDATE categorias SET nombre = :nombre WHERE id_categoria = :id");
            return $stmt->execute([':nombre' => trim($nombre), ':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function eliminar($id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM categorias WHERE id_categoria = :id");
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            return false; // Retorna false si hay productos usando esta categoría
        }
    }
}
?>
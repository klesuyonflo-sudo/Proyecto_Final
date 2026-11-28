<?php
require_once __DIR__ . '/../bd/conexion.php';

class UsuarioModel {
    private $conn;

    public function __construct() {
        $db = new Conexion();
        $this->conn = $db->getConnection();
    }

    public function login($usuario, $clave) {
        $query = "SELECT * FROM usuarios WHERE usuario = :usuario AND clave = :clave";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':usuario' => $usuario, ':clave' => $clave]);
        return $stmt->fetch();
    }
}
?>
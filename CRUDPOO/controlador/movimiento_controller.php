<?php
require_once __DIR__ . '/../modelo/producto_model.php';
require_once __DIR__ . '/../modelo/movimiento_model.php';

class MovimientoController {
    private $productoModel;
    private $movModel;

    public function __construct() {
        $this->productoModel = new ProductoModel();
        $this->movModel = new MovimientoModel();
    }

    public function entrada() {
        session_start();
        if (!isset($_SESSION['usuario'])) { header("Location: index.php?c=auth&a=login"); exit(); }
        $productos = $this->productoModel->listar();
        require_once __DIR__ . '/../vistas/entrada.php';
    }

    public function guardarEntrada() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->movModel->registrarEntrada(
                $_POST['id_producto'], 
                $_POST['num_guia'], 
                $_POST['cantidad'], 
                $_SESSION['id_usuario']
            );
        }
        header("Location: index.php?c=producto&a=index&msg=entrada_ok");
    }

    public function salida() {
        session_start();
        if (!isset($_SESSION['usuario'])) { header("Location: index.php?c=auth&a=login"); exit(); }
        $productos = $this->productoModel->listar();
        require_once __DIR__ . '/../vistas/salida.php';
    }

    public function guardarSalida() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $res = $this->movModel->registrarSalida(
                $_POST['id_producto'], 
                $_POST['destino'], 
                $_POST['cantidad'], 
                $_SESSION['id_usuario']
            );
            if (!$res) {
                header("Location: index.php?c=movimiento&a=salida&error=stock");
                exit();
            }
        }
        header("Location: index.php?c=producto&a=index&msg=salida_ok");
    }

    public function historial() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?c=auth&a=login");
            exit();
        }

        $buscar       = isset($_GET['buscar']) ? $_GET['buscar'] : '';
        $tipo         = isset($_GET['tipo']) ? $_GET['tipo'] : '';
        $id_usuario   = isset($_GET['usuario']) ? $_GET['usuario'] : '';
        $fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
        $fecha_fin    = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';

        $movimientos = $this->movModel->buscarMovimientos($buscar, $tipo, $id_usuario, $fecha_inicio, $fecha_fin);
        $usuarios    = $this->movModel->listarUsuarios();

        require_once __DIR__ . '/../vistas/historial.php';
    }
}
?>
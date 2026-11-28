<?php
require_once __DIR__ . '/../modelo/producto_model.php';
require_once __DIR__ . '/../modelo/categoria_model.php';

class ProductoController {
    private $model;
    private $catModel;

    public function __construct() {
        $this->model = new ProductoModel();
        $this->catModel = new CategoriaModel();
    }

    public function index() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?c=auth&a=login");
            exit();
        }

        $buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';
        $id_categoria = isset($_GET['categoria']) ? $_GET['categoria'] : '';
        $estado = isset($_GET['estado']) ? $_GET['estado'] : '';

        $productos = $this->model->buscarProductos($buscar, $id_categoria, $estado);
        $criticos = $this->model->listarCriticos();
        $categorias = $this->catModel->listar();
        require_once __DIR__ . '/../vistas/inventario.php';
    }

    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $stock_inicial = isset($_POST['stock_actual']) ? $_POST['stock_actual'] : 0;
            $nombre = urlencode($_POST['nombre']);
            $this->model->crear(
                $_POST['codigo'], 
                $_POST['nombre'], 
                $_POST['id_categoria'], 
                $_POST['ubicacion'], 
                $stock_inicial,
                $_POST['stock_minimo']
            );
            header("Location: index.php?c=producto&a=index&msg=creado&prod=$nombre");
            exit();
        }
        header("Location: index.php?c=producto&a=index");
    }

    public function editar() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = urlencode($_POST['nombre']);
            $this->model->actualizar(
                $_POST['id_producto'],
                $_POST['codigo'],
                $_POST['nombre'],
                $_POST['id_categoria'],
                $_POST['ubicacion'],
                $_POST['stock_minimo']
            );
            header("Location: index.php?c=producto&a=index&msg=editado&prod=$nombre");
            exit();
        }
        header("Location: index.php?c=producto&a=index");
    }

    public function eliminar() {
        if (isset($_GET['id'])) {
            $prodActual = $this->model->obtenerPorId($_GET['id']);
            $nombre = $prodActual ? urlencode($prodActual['nombre']) : '';

            $res = $this->model->eliminar($_GET['id']);
            if (!$res) {
                header("Location: index.php?c=producto&a=index&msg=error_eliminar&prod=$nombre");
                exit();
            }
            header("Location: index.php?c=producto&a=index&msg=eliminado&prod=$nombre");
            exit();
        }
        header("Location: index.php?c=producto&a=index");
    }
}
?>
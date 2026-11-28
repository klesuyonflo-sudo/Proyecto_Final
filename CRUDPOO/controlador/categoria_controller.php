<?php
require_once __DIR__ . '/../modelo/categoria_model.php';

class CategoriaController {
    private $model;

    public function __construct() {
        $this->model = new CategoriaModel();
    }

    public function index() {
        session_start();
        if (!isset($_SESSION['usuario'])) {
            header("Location: index.php?c=auth&a=login");
            exit();
        }
        $categorias = $this->model->listar();
        require_once __DIR__ . '/../vistas/categorias.php';
    }

    public function guardar() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nombre'])) {
            $res = $this->model->crear($_POST['nombre']);
            $msg = $res ? 'creado' : 'duplicado';
            header("Location: index.php?c=categoria&a=index&msg=$msg");
            exit();
        }
        header("Location: index.php?c=categoria&a=index");
    }

    public function editar() {
        session_start();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nombre'])) {
            $id = $_POST['id_categoria'];
            $catActual = $this->model->obtenerPorId($id);
            $anterior = urlencode($catActual['nombre']);
            $nuevo = urlencode(trim($_POST['nombre']));

            $res = $this->model->actualizar($id, $_POST['nombre']);
            if ($res) {
                header("Location: index.php?c=categoria&a=index&msg=editado&ant=$anterior&nue=$nuevo");
            } else {
                header("Location: index.php?c=categoria&a=index&msg=duplicado");
            }
            exit();
        }
        header("Location: index.php?c=categoria&a=index");
    }

    public function eliminar() {
        session_start();
        if (isset($_GET['id'])) {
            $catActual = $this->model->obtenerPorId($_GET['id']);
            $nombre = $catActual ? urlencode($catActual['nombre']) : '';

            $res = $this->model->eliminar($_GET['id']);
            $msg = $res ? 'eliminado' : 'error_eliminar';
            header("Location: index.php?c=categoria&a=index&msg=$msg&cat=$nombre");
            exit();
        }
        header("Location: index.php?c=categoria&a=index");
    }
}
?>
<?php
require_once __DIR__ . '/../modelo/usuario_model.php';

class AuthController {
    private $model;

    public function __construct() {
        $this->model = new UsuarioModel();
    }

    public function mostrarLogin() {
        require_once __DIR__ . '/../vistas/login.php';
    }

    public function procesarLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user = $_POST['usuario'];
            $pass = $_POST['clave'];
            $res = $this->model->login($user, $pass);

            if ($res) {
                session_start();
                $_SESSION['usuario'] = $res['nombre'];
                $_SESSION['rol'] = $res['rol'];
                $_SESSION['id_usuario'] = $res['id_usuario'];
                header("Location: index.php?c=producto&a=index");
            } else {
                header("Location: index.php?c=auth&a=mostrarLogin&error=1");
            }
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header("Location: index.php?c=auth&a=mostrarLogin");
    }
}
?>